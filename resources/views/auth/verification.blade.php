@extends('layouts.app')
@section('title', 'Vérification de l’adresse e-mail')
@section('content')
<div class="container page">
    <div class="auth-wrap panel">
        <p class="eyebrow">Démonstration</p>
        <h1>Vérification de l’adresse e-mail</h1>
        <p>Adresse du compte : <strong>{{ auth()->user()->email }}</strong>.</p>
        <p>L’envoi du lien de vérification sera disponible dans une prochaine version.</p>
        <a href="{{ route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'client.dashboard') }}">Retour à mon espace</a>
    </div>
</div>
@endsection
