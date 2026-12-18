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
}
