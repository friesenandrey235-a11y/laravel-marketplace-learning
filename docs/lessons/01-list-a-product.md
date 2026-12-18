# 1. List your first product

## Start in the catalog

Run the app and browse the sample items. Sign in with the local demo account from the root README, choose **List a product**, enter a name, category, slug, description, price, and stock count, then save it. Your goal is to find which files carried that one listing from the form to the page you see afterward.

## Follow the request

1. `resources/views/products/partials/form.blade.php` sets the form action to the named `products.store` route.
2. `routes/web.php` maps `POST /products` to `ProductController::store`.
3. Laravel resolves `ProductFormRequest` and checks the submitted fields.
4. The controller passes `$request->validated()` to the signed-in seller's `products()->create` relationship.
5. Eloquent inserts a row into the `products` table.
6. The controller redirects to `products.show`, and the Blade page renders the saved listing.

This is the MVC loop applied to a marketplace action: the Product model works with data, Blade views render pages, and the controller coordinates a request and response. The route maps the URL and HTTP method to the action.

```text
Listing form -> POST /products -> route -> ProductFormRequest
             -> ProductController -> Product model -> SQLite row
             -> redirect -> product page
```

The redirect is a new browser request. Refreshing the product page therefore does not submit the create form again.

## Read the resource routes

| Marketplace action | HTTP route | Controller method |
| --- | --- | --- |
| Browse the catalog | `GET /products` | `index` |
| Show a blank form | `GET /products/create` | `create` |
| Save a new listing | `POST /products` | `store` |
| Show one listing | `GET /products/{product}` | `show` |
| Show the edit form | `GET /products/{product}/edit` | `edit` |
| Save an edit | `PUT` or `PATCH /products/{product}` | `update` |
| Remove a listing | `DELETE /products/{product}` | `destroy` |

The catalog and product pages are public. The create and edit forms require sign-in, and the owner policy protects edits and deletion.

## Try it

Run `php artisan route:list --path=products` and find the row for `POST products`. Match its action to the method in `ProductController`.

**Checkpoint:** Why are `create` and `store` separate methods? One displays a page; the other validates input and changes the database.
