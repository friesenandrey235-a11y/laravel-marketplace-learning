@extends('layouts.app')

@section('title', 'Your orders')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Buyer account</p>
            <h1>My orders</h1>
            <p class="lead">Each order belongs to your account and keeps the product details that were true when you placed it.</p>
        </div>
    </div>

    @if ($orders->isEmpty())
        <section class="empty-state">
            <p class="eyebrow">No orders yet</p>
            <h2>Your first order starts in the catalog.</h2>
            <p>Add an available product to your cart, then sign in to place a demo order.</p>
            <a class="button" href="{{ route('products.index') }}">Browse products</a>
        </section>
    @else
        <section class="table-card" aria-label="Your orders">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Order</th>
                            <th scope="col">Placed</th>
                            <th scope="col">Items</th>
                            <th scope="col">Status</th>
                            <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td><a class="product-link" href="{{ route('orders.show', $order) }}">Order #{{ $order->id }}</a></td>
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
