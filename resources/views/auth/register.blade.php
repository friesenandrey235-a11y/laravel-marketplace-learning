@extends('layouts.app')

@section('title', 'Become a seller')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Join Market Workshop</p>
            <h1>Become a seller</h1>
            <p class="lead">Create an account so new product listings belong to you.</p>
        </div>
    </div>

    <section class="form-card">
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="field">
                <label for="name">Your name</label>
                <input id="name" name="name" type="text" maxlength="120" value="{{ old('name') }}" required autocomplete="name" @if ($errors->has('name')) aria-invalid="true" @endif>
                @error('name')
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" maxlength="255" value="{{ old('email') }}" required autocomplete="email" @if ($errors->has('email')) aria-invalid="true" @endif>
                @error('email')
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" aria-describedby="password-help" @if ($errors->has('password')) aria-invalid="true" @endif>
                <p class="field-help" id="password-help">Use at least eight characters for this learning app.</p>
                @error('password')
                    <p class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
            </div>

            <div class="form-actions">
                <button class="button" type="submit">Create seller account</button>
                <a class="text-link" href="{{ route('login') }}">I already have an account</a>
            </div>
        </form>
    </section>
@endsection
