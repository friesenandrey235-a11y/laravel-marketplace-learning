# 6. Keep a shopping cart

## Start with the buyer's next action

Ravi has found the adjustable desk lamp and wants to keep it while he looks at other listings. Add the lamp to the cart, change its quantity, and remove it again. The product stays in the catalog throughout: a cart is temporary buyer state, not a new kind of product.

## What the session remembers

The cart stores a product ID and quantity for each line. Session data lives on the server; the browser keeps a session cookie that lets Laravel retrieve that data on the next request. The cart does not trust a price sent by the browser. When the cart page renders, it loads the current products and reads their current prices and stock from the database.

The cart flow follows these requests:

1. A product page sends a POST request to the cart route.
2. CartController stores one product ID and increases its quantity in the session.
3. The cart page loads those IDs from the products table and shows current prices.
4. A PATCH request changes a quantity, or a DELETE request removes a line.
5. The page checks availability and stock again before enabling checkout.

The cart and its contents are not saved as order records yet. That happens only after a signed-in buyer submits checkout.

## Why calculate in cents?

Prices are decimal strings such as 24.90. Binary floating point cannot represent many decimal fractions exactly, so CartController converts amounts to integer cents while it calculates line totals. It formats the result back into a two-place decimal string for display and database storage.

This is a small learning example for one currency. A larger application would usually introduce a money value object or a dedicated money library, define currency explicitly, and handle taxes and rounding rules.

## Explore the files

| File | What it does in Ravi's cart story |
| --- | --- |
| routes/web.php | Gives cart lines separate add, update, and remove HTTP actions |
| app/Http/Controllers/CartController.php | Reads the session, checks current stock, and calculates totals |
| resources/views/products/show.blade.php | Adds one available product to the cart |
| resources/views/cart/index.blade.php | Shows editable quantities and current database prices |
| resources/views/layouts/app.blade.php | Shows the number of units held in the session |

## Try it

1. Add a product, browse another page, and open the cart. The line should still be there.
2. Add the same product again. It should become one line with a larger quantity.
3. Change the quantity, then remove the line.
4. Add more units than the listing has in stock. The server should keep the requested amount from being ordered.
5. Change a listing's price as its seller, then refresh the cart and compare the displayed price.

**Checkpoint:** Which values come from the session, and which values does the cart reload from the database? Why is the price not accepted from a hidden form field?

The next lesson turns a valid cart into an order without collecting payment.
