<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A product is one listing in the marketplace catalog.
 */
#[Fillable(['category_id', 'name', 'slug', 'description', 'price', 'stock', 'is_available'])]
class Product extends Model
{
    /** Keep database decimals as fixed two-place strings for display. */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    /** Each product belongs to the category selected in its listing form. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * A listing may have no seller only when it predates the ownership lesson.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
