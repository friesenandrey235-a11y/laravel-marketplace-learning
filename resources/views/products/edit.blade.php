@extends('layouts.app')

@section('title', 'Edit ' . $product->name)

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Update · third step of CRUD</p>
            <h1>Edit this listing</h1>
            <p class="lead">The existing product fills the form. Saving sends a <code>PUT</code> update.</p>
        </div>
    </div>

    <section class="form-card">
        {{-- The resource route and hidden method field tell Laravel this form updates a product. --}}
        @include('products.partials.form', [
            'formAction' => route('products.update', $product),
            'isEditing' => true,
        ])
    </section>
@endsection
