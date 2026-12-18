# 8. Process a seller order

## Start with the seller's next action

Mia has listed a desk lamp. Ravi placed a demo order for it, and now Mia needs to see the order and move it through the small fulfillment flow. Sign in as Mia and open **My sales**. Confirm the order, then mark it shipped.

This account can be both a buyer and a seller. The seller's order list is scoped to orders whose seller_id is Mia's user ID; the buyer's order list remains scoped to Ravi's user ID.

## One seller owns this order

This learning version allows one seller per order. CartController refuses a second seller's product in the same cart and checks the rule again during checkout. The orders table records both user_id for the buyer and seller_id for the seller.

This is a deliberate boundary for the lesson: one seller can make the fulfillment decision for one order. A larger marketplace that allows mixed-seller carts would usually split the purchase into seller sub-orders or shipment groups. That design adds another relationship and is a good advanced database exercise.

## Follow the status transition

The example workflow has three states:

    placed -> confirmed -> shipped

The seller can move only one step at a time. OrderPolicy checks that the signed-in seller owns the order and that it is still in a state that can advance. OrderController reloads and locks the order inside a transaction, checks the transition again, and then saves the next status.

The form sends the requested status, but the server decides whether that transition is legal. Hiding a button in Blade is useful for the interface; the policy and controller check are what protect the route if a seller changes the request manually.

The buyer can still cancel while the status is placed. Both the seller transition and buyer cancellation lock the same order row, so only one of those competing transitions can succeed. A shipped or cancelled order cannot be advanced again.

## Explore the files

| File | What it does in Mia's seller story |
| --- | --- |
| database/migrations/*add_seller_id_to_orders_table.php | Connects an order to its seller while preserving earlier rows |
| app/Models/User.php | The sales relationship returns this seller's orders |
| app/Models/Order.php | BelongsTo identifies both buyer and seller |
| app/Policies/OrderPolicy.php | Separates buyer cancellation from seller order access |
| app/Http/Controllers/OrderController.php | Lists, displays, and advances seller orders |
| routes/web.php | Adds authenticated seller order pages and a status update route |
| resources/views/seller/orders/ | Shows the seller's orders and the next available action |

Read Laravel's [authorization guide](https://laravel.com/docs/13.x/authorization) and [pessimistic locking guide](https://laravel.com/docs/13.x/queries#pessimistic-locking) after following the update request.

## Try it

1. Register two sellers and create a product with each account.
2. As a buyer, add one seller's product to the cart. Try adding a product from the other seller; the app should ask you to make separate orders.
3. Place the order and sign in as its seller.
4. Confirm the order, then mark it shipped. Try to skip directly to shipped before confirming.
5. Sign in as the other seller and try to open the first seller's order URL.
6. Place another order and cancel it as the buyer before the seller confirms it.

**Checkpoint:** Why does this small project store seller_id on orders? What extra table or relationship would you introduce if one order could contain several sellers?

The app records demo fulfillment states only. It does not calculate shipping, send notifications, or integrate with a payment provider.
