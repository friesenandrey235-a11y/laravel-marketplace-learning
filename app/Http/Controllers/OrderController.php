<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Show the signed-in buyer their order history and one order at a time.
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
}
