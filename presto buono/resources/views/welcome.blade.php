@extends('layouts.app')

@section('content')

<div class="container text-center mt-5">

    <h1 class="mb-4">Benvenuto nel Marketplace</h1>

    <p class="mb-4">
        Libera gli oggetti che non ti piacciono più!
    </p>

    @auth
        <a href="{{ route('articles.create') }}" class="btn btn-primary">
            Inserisci annuncio
        </a>
    @else
        <a href="/login" class="btn btn-primary me-2">Login</a>
        <a href="/register" class="btn btn-success">Registrati</a>
    @endauth

</div>

@endsection