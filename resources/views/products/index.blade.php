@extends('layouts.app')

@section('title', 'Product catalog')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Market catalog</p>
            <h1>Products</h1>
            <p class="lead">Each row is a listing from the <code>products</code> table, joined to its category.</p>
        </div>
        @auth
            <a class="button" href="{{ route('products.create') }}">List a product</a>
        @else
            <a class="button" href="{{ route('register') }}">Become a seller</a>
        @endauth
    </div>

    @if ($products->isEmpty())
        {{-- An empty catalog is a useful first state: create a listing to see a row appear. --}}
        <section class="empty-state">
            <p class="eyebrow">No products in the catalog yet</p>
            <h2>Your first listing starts with a form.</h2>
            <p>Sign in as a seller, choose a category, enter a price and stock count, then follow the saved row here.</p>
            @auth
                <a class="button" href="{{ route('products.create') }}">Create the first listing</a>
            @else
                <a class="button" href="{{ route('register') }}">Become the first seller</a>
            @endauth
        </section>
    @else
        {{-- Eager-loaded category data lets this table show each relationship without extra queries per row. --}}
        <section class="table-card" aria-label="Products">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Category</th>
                            <th scope="col">Seller</th>
                            <th scope="col">Price</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <a class="product-link" href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                                    <span class="table-subtitle">/{{ $product->slug }}</span>
                                </td>
                                <td>{{ $product->category->name }}</td>
                                <td>{{ $product->seller?->name ?? 'Legacy listing' }}</td>
                                <td>${{ $product->price }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>
                                    <span class="badge {{ $product->seller_id !== null && $product->is_available && $product->stock > 0 ? 'badge-available' : 'badge-unavailable' }}">
                                        {{ $product->seller_id === null ? 'Read only' : (! $product->is_available ? 'Unavailable' : ($product->stock > 0 ? 'Available' : 'Out of stock')) }}
                                    </span>
                                </td>
                                <td class="table-actions">
                                    @can('update', $product)
                                        <a href="{{ route('products.edit', $product) }}">Edit</a>
                                    @else
                                        <span class="table-subtitle">View only</span>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination keeps the catalog useful as the student adds sample products. --}}
            @if ($products->hasPages())
                <div class="pagination-wrap">{{ $products->links() }}</div>
            @endif
        </section>
    @endif
@endsection
