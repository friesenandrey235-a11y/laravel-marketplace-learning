@extends('layouts.app')

@section('title', 'List a product')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Create · first step of CRUD</p>
            <h1>List a product</h1>
            <p class="lead">The browser sends these listing fields to Laravel when you save the form.</p>
        </div>
    </div>

    <section class="form-card">
        {{-- Create and edit share fields so both paths teach the same form behavior. --}}
        @include('products.partials.form', [
            'formAction' => route('products.store'),
            'isEditing' => false,
        ])
    </section>
@endsection
