@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <article class="detail-card">
        <header class="detail-heading">
            <div>
                <p class="eyebrow">A product in the catalog</p>
                <h1>{{ $product->name }}</h1>
                <p class="table-subtitle">/{{ $product->slug }}</p>
                <p class="category-line">Filed under <span class="badge badge-category">{{ $product->category->name }}</span></p>
                <p class="category-line">Listed by {{ $product->seller?->name ?? 'an earlier catalog entry' }}</p>
            </div>
            <span class="badge {{ $product->seller_id !== null && $product->is_available && $product->stock > 0 ? 'badge-available' : 'badge-unavailable' }}">
                {{ $product->seller_id === null ? 'Read only' : (! $product->is_available ? 'Unavailable' : ($product->stock > 0 ? 'Available' : 'Out of stock')) }}
            </span>
        </header>

        <dl class="product-facts">
            <div>
                <dt>Price</dt>
                <dd>${{ $product->price }}</dd>
            </div>
            <div>
                <dt>Units in stock</dt>
                <dd>{{ $product->stock }}</dd>
            </div>
        </dl>

        {{-- Curly braces escape descriptions so listing text is displayed as text, not HTML. --}}
        <div class="product-description preserve-lines">{{ $product->description }}</div>

        <footer class="detail-actions">
            <a class="button button-secondary" href="{{ route('products.index') }}">Back to catalog</a>
            @if ($product->seller_id !== null && $product->is_available && $product->stock > 0)
                <form method="POST" action="{{ route('cart.store', $product) }}">
                    @csrf
                    <button class="button" type="submit">Add to cart</button>
                </form>
            @elseif ($product->seller_id === null)
                <span class="badge badge-unavailable">Older listing cannot be ordered</span>
            @else
                <span class="badge badge-unavailable">Out of stock</span>
            @endif

            @can('update', $product)
                <a class="button" href="{{ route('products.edit', $product) }}">Edit listing</a>
            @endcan

            @can('delete', $product)
                {{-- DELETE uses a POST form because browser forms do not send DELETE directly. --}}
                <form method="POST" action="{{ route('products.destroy', $product) }}">
                    @csrf
                    @method('DELETE')
                    <button class="button button-danger" type="submit">Delete listing</button>
                </form>
            @endcan
        </footer>
    </article>
@endsection
