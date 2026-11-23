@extends('layouts.app')
@section('title', 'Inscription')
@section('content')
<div class="container page">
    <div class="auth-wrap panel">
        <span class="square-icon"><x-icon name="user"/></span>
        <h1 class="mt-3">Créer un compte</h1>
        <p class="lede">Inscrivez-vous pour réserver votre premier trajet.</p>
        <form method="post" action="{{ route('register') }}" class="form-stack">
            @csrf
            <div>
                <label for="name">Nom complet</label>
                <input class="form-control" id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100" required>
            </div>
            <div>
                <label for="email">Adresse e-mail</label>
                <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>
            <div>
                <label for="password">Mot de passe</label>
                <input class="form-control" id="password" name="password" type="password" minlength="8" autocomplete="new-password" aria-describedby="aide-mdp" required>
                <small id="aide-mdp" class="muted">8 caractères minimum.</small>
            </div>
            <div>
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>
            <button class="btn btn-primary">Créer mon compte</button>
        </form>
        <p class="mb-0 mt-4">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
    </div>
</div>
@endsection
