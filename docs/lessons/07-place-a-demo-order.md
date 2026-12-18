# 7. Place a demo order

## Start with a real order story

Ravi is ready to buy the desk lamp. Sign in, add the lamp to the cart, and choose **Place demo order**. The app should save one order, save one order-item row, reduce stock, and show the new order. If any item is unavailable, the whole checkout should stop without leaving a half-created order.

## Two tables keep two kinds of facts

The orders table stores the buyer, the seller, the current status, and the total. The order_items table stores one row for each product line. It copies the product name and price into that row, along with the quantity and line total.

The order item is a snapshot. If a seller later changes the listing name or price, an order that was already placed still shows what Ravi ordered and what that price was then. The optional product foreign key can become null if a listing is removed; the saved snapshot remains.

## Follow checkout

1. The signed-in buyer sends the cart to the checkout route.
2. CartController starts a database transaction.
3. For every product ID, the controller reloads the product, checks availability and stock, and reads its current price.
4. It creates the order and its order-item rows, then reduces stock.
5. It saves the final total and commits all changes together.
6. The cart session is cleared only after the transaction succeeds.

DB::transaction commits if its closure succeeds. If an exception is thrown, Laravel rolls back the database writes in that closure. This keeps the order, line items, and stock changes together. The controller also asks for a row lock where the database driver supports it so another checkout cannot change the same stock row midway through this transaction.

Market Workshop runs on SQLite for easy local setup. SQLite does not demonstrate every production database's row-lock behavior, so compare this lesson with the database engine you plan to deploy.

## Keep the buyer's history private

The orders route requires sign-in. OrderPolicy adds the resource-specific rule: the signed-in user ID must match the buyer ID stored on the requested order. The order list is also queried through the current user's orders relationship.

This project treats one account as both a possible seller and buyer. There is no role column because the current features do not need separate account types. A cart can contain products from one seller only, so the order has one clear seller who can process it in the next lesson.

## Try one status transition

A buyer may cancel an order while its status is still placed. OrderPolicy checks both ownership and status. OrderController locks the order, returns each surviving product quantity to stock, and marks the order cancelled inside one transaction. A second cancellation is denied, so the same units cannot be restored twice.

This lesson introduces placed and cancelled. The next lesson adds seller confirmation and shipping states to this small demo workflow.

## Explore the files

| File | What it teaches |
| --- | --- |
| database/migrations/*create_orders_and_order_items_tables.php | Separate an order summary from its line-item rows |
| app/Models/User.php | HasMany relationships describe a buyer's products and orders |
| app/Models/Order.php | BelongsTo connects an order to its buyer; HasMany connects its lines |
| app/Models/OrderItem.php | Stores a historical name and price for each line |
| app/Http/Controllers/CartController.php | Coordinates stock checks and writes inside a transaction |
| app/Http/Controllers/OrderController.php | Cancels a placed order and restores its stock |
| app/Policies/OrderPolicy.php | Prevents one buyer from opening another buyer's order |
| resources/views/orders/ | Shows only the signed-in buyer's saved order history |

Read Laravel's [database transaction guide](https://laravel.com/docs/13.x/database#database-transactions) and [pessimistic locking guide](https://laravel.com/docs/13.x/queries#pessimistic-locking) after following the checkout.

## Try it

1. Add two different products and place an order.
2. Open **My orders** and inspect the order total and its lines.
3. As a seller, edit a product's price. The past order should keep its original price.
4. Cancel an order while it is still placed and check that the units return to stock.
5. Try to cancel it again or open another buyer's order. The server should deny both actions.
6. Reduce a product's stock, then try to order more than remains. Checkout should reject the cart without creating partial order rows.

**Checkpoint:** What must be written inside the same transaction? Explain what could go wrong if stock were reduced in a separate request after the order was saved.

This is a simulated checkout. It does not take money, calculate tax, collect a shipping address, or send a real order to a seller.
