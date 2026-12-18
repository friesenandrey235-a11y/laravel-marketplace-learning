@extends('layouts.app')

@section('title', 'Your cart')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Your shopping session</p>
            <h1>Shopping cart</h1>
            <p class="lead">The cart keeps product IDs and quantities in your session. Current prices come from the database, and each demo order belongs to one seller.</p>
        </div>
    </div>

    @if ($errors->any())
        <ul class="validation-summary" role="alert">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif

    @if ($items === [])
        <section class="empty-state">
            <p class="eyebrow">Nothing here yet</p>
            <h2>Find something useful in the catalog.</h2>
            <p>Add a product to the cart to see how a browser session can hold temporary data.</p>
            <a class="button" href="{{ route('products.index') }}">Browse products</a>
        </section>
    @else
        @if (! $singleSeller)
            <p class="notice" role="status">This order must contain products from one seller. Remove older listings or items from another seller before checkout.</p>
        @endif

        <section class="table-card" aria-label="Cart items">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Line total</th>
                            <th scope="col">Availability</th>
                            <th scope="col"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>
                                    <a class="product-link" href="{{ route('products.show', $item['product']) }}">{{ $item['product']->name }}</a>
                                    <span class="table-subtitle">Seller: {{ $item['product']->seller?->name ?? 'Earlier catalog entry' }}</span>
                                </td>
                                <td>&#36;{{ $item['product']->price }}</td>
                                <td>
                                    <form class="quantity-form" method="POST" action="{{ route('cart.update', $item['product']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only" for="quantity-{{ $item['product']->id }}">Quantity for {{ $item['product']->name }}</label>
                                        <input id="quantity-{{ $item['product']->id }}" name="quantity" type="number" min="1" max="1000" value="{{ $item['quantity'] }}">
                                        <button class="button button-secondary" type="submit">Update</button>
                                    </form>
                                </td>
                                <td>&#36;{{ $item['line_total'] }}</td>
                                <td>
                                    @if ($item['can_order'])
                                        <span class="badge badge-available">Available</span>
                                    @else
                                        <span class="badge badge-unavailable">Review quantity</span>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('cart.destroy', $item['product']) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-link" type="submit">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th scope="row" colspan="3">Cart total</th>
                            <td colspan="3"><strong>&#36;{{ $total }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <div class="cart-actions">
            <a class="button button-secondary" href="{{ route('products.index') }}">Continue browsing</a>
            @auth
                <form method="POST" action="{{ route('cart.checkout') }}">
                    @csrf
                    <button class="button" type="submit" @disabled(! $canCheckout)>Place demo order</button>
                </form>
            @else
                <a class="button" href="{{ route('login') }}">Sign in to place an order</a>
            @endauth
        </div>

        <p class="field-help">This checkout is a learning exercise. It records an order and updates stock; it never collects payment.</p>
    @endif
@endsection
