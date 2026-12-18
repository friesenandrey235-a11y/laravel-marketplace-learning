@extends('layouts.app')

@section('title', 'Order #' . $order->id)

@section('content')
    <article class="detail-card">
        <header class="detail-heading">
            <div>
                <p class="eyebrow">Your order</p>
                <h1>Order #{{ $order->id }}</h1>
                <p class="table-subtitle">Placed {{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
            </div>
            <span class="badge badge-category">{{ ucfirst($order->status) }}</span>
        </header>

        <section class="order-lines" aria-label="Items in this order">
            @foreach ($order->items as $item)
                <div class="order-line">
                    <div>
                        <strong>{{ $item->product_name }}</strong>
                        <span class="table-subtitle">{{ $item->quantity }} × &#36;{{ $item->unit_price }}</span>
                    </div>
                    <strong>&#36;{{ $item->line_total }}</strong>
                </div>
            @endforeach
        </section>

        <dl class="product-facts">
            <div>
                <dt>Order total</dt>
                <dd>&#36;{{ $order->total }}</dd>
            </div>
            <div>
                <dt>Payment</dt>
                <dd>No payment collected</dd>
            </div>
        </dl>

        <footer class="detail-actions">
            <a class="button button-secondary" href="{{ route('orders.index') }}">Back to my orders</a>
            <a class="button" href="{{ route('products.index') }}">Continue browsing</a>
            @can('cancel', $order)
                <form method="POST" action="{{ route('orders.cancel', $order) }}">
                    @csrf
                    <button class="button button-danger" type="submit">Cancel order</button>
                </form>
            @endcan
        </footer>
    </article>
@endsection
