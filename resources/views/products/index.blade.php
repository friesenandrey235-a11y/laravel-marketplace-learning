@extends('layouts.app')

@section('title', 'Product catalog')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Market catalog</p>
            <h1>Products</h1>
            <p class="lead">Each row is a listing from the <code>products</code> table, joined to its category.</p>
        </div>
        <a class="button" href="{{ route('products.create') }}">List a product</a>
    </div>

    @if ($products->isEmpty())
        {{-- An empty catalog is a useful first state: create a listing to see a row appear. --}}
        <section class="empty-state">
            <p class="eyebrow">No products in the catalog yet</p>
            <h2>Your first listing starts with a form.</h2>
            <p>Choose a category, enter a price and stock count, then follow the saved row here.</p>
            <a class="button" href="{{ route('products.create') }}">Create the first listing</a>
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
                                <td>${{ $product->price }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>
                                    <span class="badge {{ $product->is_available ? 'badge-available' : 'badge-unavailable' }}">
                                        {{ $product->is_available ? 'Available' : 'Unavailable' }}
                                    </span>
                                </td>
                                <td class="table-actions">
                                    <a href="{{ route('products.edit', $product) }}">Edit</a>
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
