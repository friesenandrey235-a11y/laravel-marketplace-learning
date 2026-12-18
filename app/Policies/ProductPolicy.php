<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

/**
 * Keep the listing ownership rule in one place.
 */
class ProductPolicy
{
    /**
     * Only the seller who owns a listing may change it.
     */
    public function update(User $user, Product $product): bool
    {
        return $product->seller_id !== null && $user->id === $product->seller_id;
    }

    /**
     * Deleting a listing follows the same ownership rule as editing it.
     */
    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }
}
