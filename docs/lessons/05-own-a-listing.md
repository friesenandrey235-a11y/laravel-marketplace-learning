# 5. Protect your listing

## Start with two sellers

Mia has listed a hand-carved bowl. Ravi can browse the bowl, but he should not be able to change or remove it. Sign in as the demo seller, open one of the sample listings, then register a second account and try to reach that listing's edit URL directly.

This is the difference between authentication and authorization:

- Authentication answers: who is signed in?
- Authorization answers: may this signed-in person change this particular product?

## Connect the database rows

The seller_id column in the new products migration is a nullable foreign key to users.id. It is nullable to preserve listings created before this lesson added ownership. New products are created through the signed-in user's products relationship, so Laravel fills seller_id from that user instead of trusting a value from the browser.

The relationship methods describe both directions:

- User::products() returns a HasMany relationship to product listings.
- Product::seller() returns a BelongsTo relationship to one user.

In the database, one seller can own many listings and each new listing belongs to one seller. A deleted seller leaves a null owner on an older listing because the foreign key uses nullOnDelete.

## Keep the ownership rule in a policy

ProductPolicy compares the signed-in user's ID with the product's seller_id. Laravel discovers this policy from its conventional location and name. ProductController asks Gate to authorize editing or deletion; a denied action becomes a 403 response.

The route's auth middleware only proves that someone signed in. It does not prove that the person owns the product. The policy is the resource-specific check that prevents Ravi from editing Mia's bowl.

Blade's @can directives hide edit and delete controls from a person who cannot use them. That improves the page, but it is not the security boundary: someone could type a URL or send a request manually. The controller still runs the policy on every change.

## Explore the files

| File | What it teaches |
| --- | --- |
| database/migrations/*add_seller_id_to_products_table.php | A foreign key can extend an existing table while preserving old rows |
| app/Models/User.php | HasMany describes all listings owned by a seller |
| app/Models/Product.php | BelongsTo points a listing back to its seller |
| app/Policies/ProductPolicy.php | One class groups rules about changing a product |
| app/Http/Controllers/ProductController.php | Gate::authorize enforces the rule on edit, update, and delete |
| resources/views/products/show.blade.php | @can changes which actions the page offers |

Read Laravel's [authorization guide](https://laravel.com/docs/13.x/authorization) for policies, gates, and authorization responses.

## Try it

1. Create a new listing while signed in as your account.
2. Sign out and sign in as another account.
3. Open the first seller's product page. The edit and delete controls should not appear.
4. Copy the edit page address and open it as the second seller. The server should deny the request.
5. Open the policy and explain which two IDs it compares.

**Checkpoint:** Why does hiding the Edit link with @can not replace Gate::authorize in the controller?

The next step is to let a buyer collect listings in a cart and turn the cart into an order with related line-item rows.
