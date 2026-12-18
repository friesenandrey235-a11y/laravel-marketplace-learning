# 3. Check price and stock before saving

## Try a listing with bad values

The browser form uses helpful controls such as `min`, `step`, and `required`. These improve the form, but they do not protect the server: a request can arrive without using this page. `ProductFormRequest` checks the submitted fields before the controller can save them.

To see a server-side price error, temporarily remove the `min` attribute from the price input, submit a negative price, then restore the attribute. Laravel should return to the form with the input values and a validation message.

## Read the price and stock rules

- `price` must be numeric, positive, no higher than 99,999,999.99, and have at most two decimal places.
- `stock` must be a whole number greater than or equal to zero.
- `category_id` must refer to a category that exists.
- `slug` must be unique. On update, the rule ignores the current product so its unchanged slug remains valid.

The migration stores `price` in a decimal column with two places and `stock` as an unsigned integer. These are different shapes of data, so the request rules and column types make the intended values visible. The Product model casts the price to a two-place decimal string for display. CartController later converts prices to integer cents to calculate cart and order totals; the app never collects payment.

When a rule fails, Laravel redirects back with the errors and old input. In the shared Blade form, `@error` prints the message and `old('price', $product->price)` keeps the entered price in the field. The controller saves `$request->validated()` rather than every value the browser sent.

## Read the availability checkbox

An unchecked HTML checkbox sends no value. The form includes a hidden `0` before the checkbox so the request always contains an explicit boolean-like value. `@csrf` protects the state-changing form, while `@method('PUT')` and `@method('DELETE')` let Laravel route updates and deletions even though browser forms submit GET or POST.

## Try it

Give two products the same slug. The second form should return with a slug error. Then edit a product but keep its own slug; the edit should remain valid.

**Checkpoint:** Why validate price and stock in `ProductFormRequest` if the form already sets `min` and `step`? A client can skip or change browser-side controls, so the server must enforce the rules too.
