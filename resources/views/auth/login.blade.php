@extends('layouts.app')
@section('title', 'Connexion')
@section('content')
<div class="container page">
    <div class="auth-wrap panel">
        <span class="square-icon"><x-icon name="user"/></span>
        <h1 class="mt-3">Connexion</h1>
        <p class="lede">Accédez à vos réservations et à vos billets.</p>
        <form method="post" action="{{ route('login') }}" class="form-stack">
            @csrf
            <div>
                <label for="email">Adresse e-mail</label>
                <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
            </div>
            <div>
                <label for="password">Mot de passe</label>
                <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary">Se connecter</button>
        </form>
        <p class="mb-0 mt-4">Première visite ? <a href="{{ route('register') }}">Créer un compte</a></p>
    </div>
</div>
@endsection
