<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

/**
 * Buyers can read only the orders attached to their own account.
 */
class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id;
    }

    /**
     * A buyer can cancel only their own order that has not moved past placement.
     */
    public function cancel(User $user, Order $order): bool
    {
        return $this->view($user, $order) && $order->status === 'placed';
    }

    /**
     * A seller may open an order only when the order belongs to that seller.
     */
    public function viewForSeller(User $user, Order $order): bool
    {
        return $order->seller_id !== null && $user->id === $order->seller_id;
    }

    /**
     * A seller may advance an order that has not already been shipped or cancelled.
     */
    public function updateStatus(User $user, Order $order): bool
    {
        return $this->viewForSeller($user, $order)
            && in_array($order->status, ['placed', 'confirmed'], true);
    }
}
