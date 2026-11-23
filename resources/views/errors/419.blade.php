@extends('layouts.app')
@section('title', 'Session expirée')
@section('content')
<div class="container page">
    <p class="eyebrow">Erreur 419</p>
    <h1>Session expirée</h1>
    <p class="lede">Rechargez la page ou reconnectez-vous pour continuer.</p>
    <a class="btn btn-primary" href="{{ route('accueil') }}">Retour à l’accueil</a>
</div>
@endsection
