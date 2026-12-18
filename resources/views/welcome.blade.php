@extends('layouts.app')

@section('title', 'Learn Laravel by building a marketplace')

@section('content')
    <section class="hero">
        <div class="hero-grid">
            <div>
                <p class="eyebrow">A Laravel learning project</p>
                <h1>Build a marketplace catalog. Follow every listing.</h1>
                <p class="hero-copy">
                    Start with a real action: add a product to the catalog. Follow its name,
                    category, price, and stock through Laravel's routes, validation, controller,
                    database, and Blade pages.
                </p>
                <div class="hero-actions">
                    <a class="button" href="{{ route('products.index') }}">Browse the catalog</a>
                    <a class="button button-secondary" href="{{ route('products.create') }}">List a product</a>
                </div>
            </div>

            {{-- This simple flow preview makes the MVC path visible before opening the code. --}}
            <aside class="flow-card" aria-label="The request path">
                <h2>Where does a new listing go?</h2>
                <div class="flow-step"><strong>Product form</strong><span>browser input</span></div>
                <div class="flow-step"><strong>POST /products</strong><span>web route</span></div>
                <div class="flow-step"><strong>ProductFormRequest</strong><span>checks fields</span></div>
                <div class="flow-step"><strong>category_id</strong><span>links two rows</span></div>
                <div class="flow-step"><strong>ProductController</strong><span>saves the listing</span></div>
                <div class="flow-step"><strong>products table</strong><span>keeps the row</span></div>
                <div class="flow-step"><strong>Product page</strong><span>shows the result</span></div>
            </aside>
        </div>
    </section>

    <section class="learning-section" id="learning-path">
        <div class="section-heading">
            <p class="eyebrow">A story through the code</p>
            <h2>Each lesson follows the same product.</h2>
            <p class="lead">See the code where the catalog uses it, then try a small change while the flow is still fresh.</p>
        </div>

        <div class="lesson-grid">
            <article class="lesson-card">
                <span class="lesson-number">01 · OPEN THE MARKET</span>
                <h3>Find the pieces</h3>
                <p>Meet the PHP classes that make up one product listing and learn how Laravel finds them.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">02 · LIST A PRODUCT</span>
                <h3>Follow the request</h3>
                <p>Trace the listing form from <code>GET /products/create</code> to <code>POST /products</code>.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">03 · SAVE A LISTING</span>
                <h3>Shape the products table</h3>
                <p>Choose columns for a name, category, decimal price, description, and stock count.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">04 · CHECK THE LISTING</span>
                <h3>Validate price and stock</h3>
                <p>See Laravel reject a duplicate slug, a negative price, or a non-integer stock count.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">05 · BROWSE CATEGORIES</span>
                <h3>Connect related rows</h3>
                <p>Follow the product's foreign key to a category through Eloquent relationships.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">06 · GROW THE MARKET</span>
                <h3>Add sellers and orders</h3>
                <p>Continue with ownership, login, carts, and order records after this catalog lesson.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">07 · PRACTICE</span>
                <h3>Try a small Todo app</h3>
                <p>Reuse the CRUD route and form patterns in a short optional exercise.</p>
            </article>
        </div>

        <p class="notice">
            This catalog keeps sign-in and seller ownership out of the first lesson so the listing flow stays visible.
            Add authentication and authorization before making write pages public.
        </p>
    </section>
@endsection
