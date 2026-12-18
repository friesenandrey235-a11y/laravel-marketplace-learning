@extends('layouts.app')

@section('title', 'Orders for your products')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Seller workspace</p>
            <h1>Orders for your products</h1>
            <p class="lead">This list is scoped to listings owned by your account. Open an order to confirm it or mark it shipped.</p>
        </div>
    </div>

    @if ($orders->isEmpty())
        <section class="empty-state">
            <p class="eyebrow">No sales yet</p>
            <h2>Your product orders will appear here.</h2>
            <p>Place a demo order from another account after adding one of your products to the catalog.</p>
            <a class="button" href="{{ route('products.index') }}">Browse products</a>
        </section>
    @else
        <section class="table-card" aria-label="Orders for your products">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Order</th>
                            <th scope="col">Buyer</th>
                            <th scope="col">Placed</th>
                            <th scope="col">Lines</th>
                            <th scope="col">Status</th>
                            <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td><a class="product-link" href="{{ route('seller.orders.show', $order) }}">Order #{{ $order->id }}</a></td>
                                <td>{{ $order->buyer->name }}</td>
                                <td>{{ $order->created_at->format('M j, Y') }}</td>
                                <td>{{ $order->items_count }}</td>
                                <td><span class="badge badge-category">{{ ucfirst($order->status) }}</span></td>
                                <td>&#36;{{ $order->total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="pagination-wrap">{{ $orders->links() }}</div>
            @endif
        </section>
    @endif
@endsection
