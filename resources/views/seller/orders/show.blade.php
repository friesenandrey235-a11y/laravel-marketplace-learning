@extends('layouts.app')

@section('title', 'Seller order #' . $order->id)

@section('content')
    <article class="detail-card">
        <header class="detail-heading">
            <div>
                <p class="eyebrow">Seller workspace</p>
                <h1>Order #{{ $order->id }}</h1>
                <p class="table-subtitle">Buyer: {{ $order->buyer->name }} · Placed {{ $order->created_at->format('M j, Y') }}</p>
            </div>
            <span class="badge badge-category">{{ ucfirst($order->status) }}</span>
        </header>

        <section class="order-lines" aria-label="Products in this order">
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
                <dt>Buyer</dt>
                <dd>{{ $order->buyer->name }}</dd>
            </div>
        </dl>

        <footer class="detail-actions">
            <a class="button button-secondary" href="{{ route('seller.orders.index') }}">Back to my sales</a>
            @can('updateStatus', $order)
                <form method="POST" action="{{ route('seller.orders.update-status', $order) }}">
                    @csrf
                    @method('PATCH')
                    @if ($order->status === 'placed')
                        <input type="hidden" name="status" value="confirmed">
                        <button class="button" type="submit">Confirm order</button>
                    @elseif ($order->status === 'confirmed')
                        <input type="hidden" name="status" value="shipped">
                        <button class="button" type="submit">Mark as shipped</button>
                    @endif
                </form>
            @endcan
        </footer>

        <p class="field-help">Move one step at a time: placed → confirmed → shipped. A cancelled order cannot be advanced.</p>
    </article>
@endsection
