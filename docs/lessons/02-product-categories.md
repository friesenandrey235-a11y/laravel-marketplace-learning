# 2. Connect a product to a category

## Start with the category selector

Open a product form and choose **Books**. The browser sends the category's ID in `category_id`; it does not copy the category name into the product row. That ID is a foreign key: a value in one table that points to a row in another table.

## Read the tables and models

Open `database/migrations/2026_12_18_053228_create_categories_table.php` and `database/migrations/2026_12_18_055008_create_products_table.php`. The category migration creates a unique category name. The product migration adds a `category_id` foreign key, and the database rejects a product that points to a category row that does not exist.

Then compare `app/Models/Product.php` with `app/Models/Category.php`:

- A product `belongsTo` one category. The product row stores `category_id`.
- A category `hasMany` products. Laravel looks for `category_id` on the products table.

These relationship methods let the app write `$product->category` or `$category->products` instead of manually matching IDs. `ProductController::index` uses `with('category')` to load categories alongside the current page of products. Without eager loading, printing each category name could trigger one extra query for every product row; `with` avoids that N+1 query pattern.

`CategorySeeder` adds three market sections. `ProductSeeder` looks up each category and stores its ID on sample products. `DatabaseSeeder` calls the category seeder first, then the product seeder, so the referenced rows already exist.

## Trace the selected ID

1. The `<select>` in `products/partials/form.blade.php` submits a category ID.
2. `ProductFormRequest` checks that the ID is an integer that exists in `categories`.
3. `Product::create` saves it as `category_id`; the Product model allows that validated field through `#[Fillable(...)]`.
4. SQLite checks the foreign key.
5. The controller loads the relationship, and Blade displays the category name.

## Try it

Add `Music` to the names in `CategorySeeder` and create a sample product in `ProductSeeder` that uses it. Then run:

```bash
php artisan db:seed
```

The category and listing should appear in the catalog. Running the seeder again should not duplicate a category or listing because the seeders look up rows by unique names and slugs.

**Checkpoint:** If you rename **Books** to **Reading**, which product rows need their category changed? None: products store the category ID, and the displayed name comes from the related category row.
