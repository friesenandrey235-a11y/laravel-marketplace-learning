<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Show buyer history and let a seller process orders assigned to their account.
 */
class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => $request->user()
                ->orders()
                ->withCount('items')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        return view('orders.show', [
            'order' => $order->load('items'),
        ]);
    }

    /**
     * Cancel a newly placed order and return its remaining products to stock.
     */
    public function cancel(Order $order): RedirectResponse
    {
        $cancelledOrder = DB::transaction(function () use ($order): Order {
            // Lock the order first so two requests cannot both restore its stock.
            $lockedOrder = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            Gate::authorize('cancel', $lockedOrder);

            foreach ($lockedOrder->items as $item) {
                if ($item->product_id === null) {
                    continue;
                }

                $product = Product::query()
                    ->lockForUpdate()
                    ->find($item->product_id);

                if ($product !== null) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $lockedOrder->update(['status' => 'cancelled']);

            return $lockedOrder;
        });

        return redirect()
            ->route('orders.show', $cancelledOrder)
            ->with('status', 'Your order was cancelled and its available units were returned to stock.');
    }

    /**
     * List orders that contain products from the signed-in seller.
     */
    public function sellerIndex(Request $request): View
    {
        return view('seller.orders.index', [
            'orders' => $request->user()
                ->sales()
                ->with('buyer')
                ->withCount('items')
                ->latest()
                ->paginate(10),
        ]);
    }

    /**
     * Show one order to its seller after checking the seller relationship.
     */
    public function sellerShow(Order $order): View
    {
        Gate::authorize('viewForSeller', $order);

        return view('seller.orders.show', [
            'order' => $order->load(['buyer', 'items']),
        ]);
    }

    /**
     * Allow the owning seller to move an order forward one state at a time.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:confirmed,shipped'],
        ]);

        $updatedOrder = DB::transaction(function () use ($order, $validated): Order {
            $lockedOrder = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            Gate::authorize('updateStatus', $lockedOrder);

            $nextStatus = [
                'placed' => 'confirmed',
                'confirmed' => 'shipped',
            ][$lockedOrder->status] ?? null;

            if ($validated['status'] !== $nextStatus) {
                throw ValidationException::withMessages([
                    'status' => 'Move an order forward one status at a time.',
                ]);
            }

            $lockedOrder->update(['status' => $validated['status']]);

            return $lockedOrder;
        });

        return redirect()
            ->route('seller.orders.show', $updatedOrder)
            ->with('status', 'The order status was updated.');
    }
}
