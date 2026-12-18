<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A category groups products so shoppers can browse a focused part of the catalog.
 */
#[Fillable(['name'])]
class Category extends Model
{
    /** One category can contain many product listings. */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
