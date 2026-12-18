# Market Workshop

Market Workshop is the first slice of a Laravel marketplace: a catalog where a student can create, browse, edit, and remove product listings. The lessons follow one product from its form through validation and Eloquent into SQLite, then show how its category is related.

The marketplace will grow in stages. This first module focuses on product listings and categories; sellers, sign-in, ownership rules, carts, and orders are the next lessons. Payment processing is outside the starter scope.

Code comments, interface text, and the main lessons are in English for the public Laravel community. A Russian guide is available in [`docs/ru/README.md`](docs/ru/README.md).

## Start the catalog locally

You need PHP 8.3 or newer, Composer, and the PHP SQLite extension. The first lesson uses plain CSS from `public/`, so Node.js is not required to browse the catalog.

```bash
git clone https://github.com/friesenandrey235-a11y/laravel-marketplace-learning.git
cd laravel-marketplace-learning
composer install
```

Copy `.env.example` to `.env` if you do not already have one. If `database/database.sqlite` does not exist, create an empty file there. For example, in PowerShell:

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
```

Prepare the database and start the app:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open the local address printed by `artisan serve`. The seeders add three categories and three sample products so you can browse the catalog right away. The SQLite database and local listings stay on your machine; they are not part of GitHub.

## Follow one listing through the app

When you submit **List a product**, Laravel passes the listing through a small set of files. Each one has a job the lessons explain in the order the request meets it.

1. The browser sends the form to `POST /products`.
2. [`routes/web.php`](routes/web.php) connects the URL to `ProductController::store`.
3. [`ProductFormRequest.php`](app/Http/Requests/ProductFormRequest.php) checks the name, category, slug, description, price, stock, and availability value.
4. [`ProductController.php`](app/Http/Controllers/ProductController.php) saves only the validated values.
5. [`Product.php`](app/Models/Product.php) represents the product row; the migration describes its columns.
6. The `category_id` foreign key connects the product to [`Category.php`](app/Models/Category.php). One category can have many products; each product belongs to one category.
7. A Blade page displays the saved listing and links to edit or delete it.

This sequence is the learning method: start with a marketplace action, trace the data, and inspect where it lands. The comments explain meaningful code blocks; the lessons add the reasoning and small practice tasks.

## What this first module teaches

| Marketplace action | Where to look | Backend idea |
| --- | --- | --- |
| Browse products | `ProductController::index` and `products/index.blade.php` | Eloquent queries, eager loading, pagination |
| Open a listing form | `ProductController::create` and `products/create.blade.php` | A GET request can render a form without changing data |
| Save a listing | `store`, `ProductFormRequest`, and `Product::create` | POST, validation, mass assignment, persistence |
| Follow a category | `Product::category`, `Category::products`, and `category_id` | Eloquent `belongsTo`/`hasMany` and a foreign key |
| Save an edit | `update` and the shared form partial | PUT, old form input, a unique slug rule |
| Remove a listing | `destroy` and the delete form | DELETE, CSRF protection, redirects |

The schema stores price as a decimal with two places and stock as a non-negative whole number. The product form validates both before saving. The availability checkbox is a listing status; it does not change inventory or create an order yet.

## Project map

```text
app/Http/Controllers/       Coordinate catalog requests and responses
app/Http/Requests/          Validate product listing input
app/Models/                 Represent products, categories, and users
database/migrations/        Describe catalog tables and foreign keys
database/seeders/           Add starter categories and sample listings
resources/views/layouts/    Share the catalog frame and navigation
resources/views/products/   Render the catalog, forms, and product page
routes/web.php              Connect catalog URLs to controller actions
public/css/                 Keep the first UI lesson build-tool free
docs/                       Explain this marketplace catalog feature
```

## Next modules

1. Connect listings to sellers and add sign-in plus policies so sellers manage their own products.
2. Add a cart, then model an order and its `order_items` as related database rows.
3. Add simulated order status changes; keep real payment integration as a separate advanced topic.

This local learning app intentionally has no authentication or seller ownership yet. Anyone using it locally can change listings. Add access rules before deploying write pages publicly.
