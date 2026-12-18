@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Welcome back</p>
            <h1>Sign in to your seller account</h1>
            <p class="lead">Your listings stay connected to the account that created them.</p>
        </div>
    </div>

    <section class="form-card">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" maxlength="255" value="{{ old('email') }}" required autocomplete="email" @if ($errors->has('email')) aria-invalid="true" @endif>
                @error('email')
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" @if ($errors->has('password')) aria-invalid="true" @endif>
                @error('password')
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field checkbox-field">
                <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                <label for="remember">Remember me on this device</label>
            </div>

            <div class="form-actions">
                <button class="button" type="submit">Sign in</button>
                <a class="text-link" href="{{ route('register') }}">Create a seller account</a>
            </div>
        </form>
    </section>
@endsection
