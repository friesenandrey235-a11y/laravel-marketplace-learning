<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Keep a buyer's cart in their session and turn it into one database order.
 */
class CartController extends Controller
{
    /**
     * Read current product prices from the database when displaying the cart.
     */
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $cart = is_array($cart) ? $cart : [];
        $normalizedCart = [];
        $items = [];
        $totalCents = 0;
        $canCheckout = true;
        $singleSeller = true;
        $cartSellerId = null;

        foreach ($cart as $productId => $quantity) {
            $validQuantity = filter_var($quantity, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1, 'max_range' => 1000],
            ]);

            if (! ctype_digit((string) $productId) || $validQuantity === false) {
                unset($cart[$productId]);

                continue;
            }

            $normalizedCart[(int) $productId] = $validQuantity;
        }

        $cart = $normalizedCart;

        $products = Product::query()
            ->with('seller')
            ->whereKey(array_keys($cart))
            ->get()
            ->keyBy('id');

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);

            if ($product === null) {
                unset($cart[$productId]);

                continue;
            }

            $lineCents = $this->priceToCents($product->price) * $quantity;
            $lineCanBeOrdered = $product->is_available && $product->stock >= $quantity;
            $canCheckout = $canCheckout && $lineCanBeOrdered;

            if ($product->seller_id === null) {
                $singleSeller = false;
                $canCheckout = false;
            } elseif ($cartSellerId === null) {
                $cartSellerId = $product->seller_id;
            } elseif ($cartSellerId !== $product->seller_id) {
                $singleSeller = false;
                $canCheckout = false;
            }

            $totalCents += $lineCents;

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'line_total' => $this->centsToDecimal($lineCents),
                'can_order' => $lineCanBeOrdered,
            ];
        }

        $request->session()->put('cart', $cart);

        return view('cart.index', [
            'items' => $items,
            'total' => $this->centsToDecimal($totalCents),
            'canCheckout' => $canCheckout && $items !== [],
            'singleSeller' => $singleSeller,
        ]);
    }

    /**
     * Add one available unit, while respecting the listing's current stock.
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        if ($product->seller_id === null) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'This earlier listing has no seller account and cannot be ordered.']);
        }

        if (! $product->is_available || $product->stock < 1) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'This product is not available to order right now.']);
        }

        $cart = $request->session()->get('cart', []);
        $cart = is_array($cart) ? $cart : [];

        // Keep a demo order tied to one seller so one person owns the status workflow.
        foreach (array_keys($cart) as $existingProductId) {
            if (! ctype_digit((string) $existingProductId)) {
                continue;
            }

            $existingProduct = Product::query()->find($existingProductId);

            if (
                $existingProduct !== null
                && $existingProduct->seller_id !== $product->seller_id
            ) {
                return redirect()
                    ->route('cart.index')
                    ->withErrors(['cart' => 'This learning app keeps each order with one seller. Remove the other seller’s products first.']);
            }
        }

        $currentQuantity = (int) ($cart[$product->id] ?? 0);

        if ($currentQuantity >= min($product->stock, 1000)) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'The cart quantity cannot be higher than the available stock or 1,000 units.']);
        }

        $cart[$product->id] = $currentQuantity + 1;
        $request->session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('status', 'The product was added to your cart.');
    }

    /**
     * Change one line quantity after checking it against current stock.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $cart = $request->session()->get('cart', []);
        $cart = is_array($cart) ? $cart : [];

        if (! array_key_exists($product->id, $cart)) {
            return redirect()->route('cart.index');
        }

        if (! $product->is_available || $validated['quantity'] > $product->stock) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'The requested quantity is no longer available.']);
        }

        $cart[$product->id] = (int) $validated['quantity'];
        $request->session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('status', 'Your cart quantity was updated.');
    }

    /**
     * Remove one product from the current session cart.
     */
    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        $cart = is_array($cart) ? $cart : [];
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('status', 'The product was removed from your cart.');
    }

    /**
     * Verify stock and create the order plus its price snapshots in one transaction.
     */
    public function checkout(Request $request): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        $cart = is_array($cart) ? $cart : [];

        if ($cart === []) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'Add an available product before placing an order.']);
        }

        $order = DB::transaction(function () use ($cart, $request): Order {
            $sellerId = null;
            $lockedProducts = [];
            $totalCents = 0;
            $maximumOrderCents = 9_999_999_999_999_999;

            foreach ($cart as $productId => $quantity) {
                $validQuantity = filter_var($quantity, FILTER_VALIDATE_INT, [
                    'options' => ['min_range' => 1, 'max_range' => 1000],
                ]);

                if (! ctype_digit((string) $productId) || $validQuantity === false) {
                    throw ValidationException::withMessages([
                        'cart' => 'A cart item is no longer valid. Review the cart and try again.',
                    ]);
                }

                $product = Product::query()
                    // Engines with row-lock support keep stock stable until this transaction ends.
                    ->lockForUpdate()
                    ->find($productId);

                if (
                    $product === null
                    || ! $product->is_available
                    || $product->stock < $validQuantity
                    || $product->seller_id === null
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'A cart item changed or sold out. Review the cart and try again.',
                    ]);
                }

                if ($sellerId !== null && $sellerId !== $product->seller_id) {
                    throw ValidationException::withMessages([
                        'cart' => 'This learning app keeps each order with one seller. Split the cart and try again.',
                    ]);
                }

                $sellerId = $product->seller_id;
                $lockedProducts[] = [
                    'product' => $product,
                    'quantity' => $validQuantity,
                ];
            }

            if ($sellerId === null) {
                throw ValidationException::withMessages([
                    'cart' => 'Add a product from a seller account before placing an order.',
                ]);
            }

            $seller = User::query()->findOrFail($sellerId);
            $order = $request->user()->orders()->make([
                'status' => 'placed',
                'total' => '0.00',
            ]);
            $order->seller()->associate($seller);
            $order->save();

            foreach ($lockedProducts as $line) {
                $product = $line['product'];
                $quantity = $line['quantity'];
                $unitCents = $this->priceToCents($product->price);
                $lineCents = $unitCents * $quantity;

                if ($totalCents > $maximumOrderCents - $lineCents) {
                    throw ValidationException::withMessages([
                        'cart' => 'The order total is larger than this learning app can store.',
                    ]);
                }

                $totalCents += $lineCents;

                // Save the name and price now so later listing edits cannot rewrite order history.
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'line_total' => $this->centsToDecimal($lineCents),
                ]);

                $product->stock -= $quantity;
                $product->save();
            }

            $order->update(['total' => $this->centsToDecimal($totalCents)]);

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'Your demo order has been placed. No payment was collected.');
    }

    /**
     * Convert a two-place decimal string to integer cents for exact arithmetic.
     */
    private function priceToCents(string $price): int
    {
        [$whole, $fraction] = array_pad(explode('.', $price, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }

    /**
     * Format integer cents as a database-friendly decimal string.
     */
    private function centsToDecimal(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }
}
