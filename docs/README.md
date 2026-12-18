# Learn Laravel by listing a product

Use the catalog as the lesson. Open the app, choose a real marketplace action, then follow the exact request through the files that handled it. You do not need to memorize every Laravel concept before you can explain one product listing.

## Follow one product

1. [List your first product](lessons/01-list-a-product.md) — trace the listing form from the browser to the product page.
2. [Connect a product to a category](lessons/02-product-categories.md) — learn foreign keys, `belongsTo`, `hasMany`, and eager loading through catalog rows.
3. [Check price and stock](lessons/03-validate-a-listing.md) — read the validation rules and see how Blade returns helpful form errors.
4. [Become a seller](lessons/04-create-a-seller-account.md) — register, sign in, and follow a password into Laravel's session authentication.
5. [Protect your listing](lessons/05-own-a-listing.md) — connect users to products and use a policy to check ownership before edits or deletion.
6. [Keep a shopping cart](lessons/06-keep-a-cart-in-session.md) — store product IDs and quantities in a browser session and recalculate current prices.
7. [Place a demo order](lessons/07-place-a-demo-order.md) — create an order and line items in one database transaction while reducing stock.
8. [Process a seller order](lessons/08-process-a-seller-order.md) — scope the seller's order list and advance a status through policy-protected steps.

## Study each change

Before reading a lesson, predict what should happen. For example: should a listing with a negative price save? Which database row should a category selector send to Laravel? Follow the named files and compare your prediction with the code.

Each lesson ties the concept to this catalog, explains the meaningful blocks, and ends with a small change and an expected result. Try one change before moving to the next module.

## Inspect the route map

The declaration in `routes/web.php` creates the catalog's resource routes. To see the URLs and controller actions, run:

```bash
php artisan route:list --path=products
```

Next, students can compare this one-seller-per-order design with seller sub-orders for a larger marketplace, then practice a Todo app as a short optional exercise. The [Laravel documentation](https://laravel.com/docs) is a good reference after you have seen the idea work in Market Workshop.
