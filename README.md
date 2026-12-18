# Market Workshop

Market Workshop is a small Laravel marketplace built as a guided backend course. A student first follows a product from its form through validation and Eloquent into SQLite, then creates a seller account and learns why only the owner may edit or remove that listing.

The course keeps the application story in view: create a listing, connect it to a category and seller, protect it with a policy, then turn a buyer's cart into related order records. Real payment processing stays outside the current scope.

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

### Try the seller flow

The sample products belong to this local demo seller:

- Email: seller@example.test
- Password: password

Use these credentials only in your local learning copy. You can also register a second seller to see the ownership rule deny edits to another account's listings.

## Follow one listing through the app

When you submit **List a product**, Laravel passes the listing through a small set of files. Each one has a job the lessons explain in the order the request meets it.

1. A signed-in seller's browser sends the form to `POST /products`.
2. [`routes/web.php`](routes/web.php) checks the session and connects the URL to `ProductController::store`.
3. [`ProductFormRequest.php`](app/Http/Requests/ProductFormRequest.php) checks the name, category, slug, description, price, stock, and availability value.
4. [`ProductController.php`](app/Http/Controllers/ProductController.php) saves validated fields through the signed-in user's seller relationship.
5. [`Product.php`](app/Models/Product.php) represents the listing; foreign keys connect it to a category and its seller.
6. [`ProductPolicy.php`](app/Policies/ProductPolicy.php) checks the seller ID before an edit or deletion is allowed.
7. A Blade page shows the listing and uses `@can` to display actions the current seller is allowed to take.

This sequence is the learning method: start with a marketplace action, trace the data, and inspect where it lands. The comments explain meaningful code blocks; the lessons add the reasoning and small practice tasks.

## Follow a buyer through checkout

1. A buyer adds product IDs and quantities to a cart held in the server-side session.
2. The cart reloads current prices and stock from the products table instead of trusting browser values.
3. A signed-in buyer submits the cart to checkout.
4. Each demo order contains products from one seller. [CartController.php](app/Http/Controllers/CartController.php) checks stock and creates the buyer order, seller relationship, and line items in one database transaction.
5. Each order item stores the product name and unit price as a snapshot, so later listing edits do not rewrite history.
6. [OrderPolicy.php](app/Policies/OrderPolicy.php) makes sure buyers can only view their own orders.

The checkout reduces stock and records a demo order. A buyer can cancel an order while it is still placed; the owning seller can then confirm it and mark it shipped. Each status change checks the relevant policy and advances one step inside a transaction. The app does not collect payment or shipping details.

## What the catalog module teaches

| Marketplace action | Where to look | Backend idea |
| --- | --- | --- |
| Browse products | `ProductController::index` and `products/index.blade.php` | Eloquent queries, eager loading, pagination |
| Open a listing form | `ProductController::create` and `products/create.blade.php` | A GET request can render a form without changing data |
| Save a listing | `store`, `ProductFormRequest`, and `User::products()->create` | POST, validation, mass assignment, persistence and ownership |
| Follow a category | `Product::category`, `Category::products`, and `category_id` | Eloquent `belongsTo`/`hasMany` and a foreign key |
| Save an edit | `update` and the shared form partial | PUT, old form input, a unique slug rule |
| Remove a listing | `destroy` and the delete form | DELETE, CSRF protection, redirects |

The schema stores price as a decimal with two places and stock as a non-negative whole number. The product form validates both before saving. The availability checkbox is separate from stock: marking a product available does not restore inventory. Cart checkout reduces stock and creates a demo order, but it does not collect payment.

## Project map

```text
app/Http/Controllers/       Coordinate catalog requests and responses
app/Http/Requests/          Validate seller account and listing input
app/Models/                 Represent products, categories, users, and orders
app/Policies/               Check seller and buyer access before changes
database/migrations/        Describe catalog tables and foreign keys
database/seeders/           Add starter categories and sample listings
resources/views/layouts/    Share the catalog frame and navigation
resources/views/products/   Render the catalog, forms, and product page
resources/views/cart/       Render the session cart
resources/views/orders/     Render one buyer's saved orders
resources/views/seller/     Render the owning seller's order workflow
routes/web.php              Connect catalog URLs to controller actions
public/css/                 Keep the first UI lesson build-tool free
docs/                       Explain the catalog, seller accounts, and ownership
```

## Next modules

1. Compare this one-seller-per-order design with seller sub-orders for a multi-vendor cart.
2. Build the optional Todo CRUD exercise using the patterns from the catalog.
3. Keep real payment integration as a separate advanced topic.

Registration and login use Laravel's session authentication. Email verification and password recovery are not implemented, and the seeded demo password is intentionally simple. This is a learning project, not a production marketplace; review and extend its account protections before deployment.
