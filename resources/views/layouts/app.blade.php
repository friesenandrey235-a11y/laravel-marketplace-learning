<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Build a Laravel marketplace catalog and follow a listing through the backend.">
    <title>@yield('title', 'Market Workshop · Laravel Learning Project')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    {{-- This shared layout gives every page the same navigation and message area. --}}
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ url('/') }}">
                <span class="brand-mark">M</span>
                <span>Market Workshop <small>Laravel learning project</small></span>
            </a>

            <nav class="site-nav" aria-label="Main navigation">
                <a href="{{ route('products.index') }}">Product catalog</a>
                @auth
                    <span class="nav-user">{{ auth()->user()->name }}</span>
                    <a class="nav-cta" href="{{ route('products.create') }}">List a product</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-logout" type="submit">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Sign in</a>
                    <a class="nav-cta" href="{{ route('register') }}">Become a seller</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="page-shell">
        @if (session('status'))
            <p class="status-message" role="status">{{ session('status') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <p>One product listing at a time: from a browser form to a related database record.</p>
    </footer>
</body>
</html>
