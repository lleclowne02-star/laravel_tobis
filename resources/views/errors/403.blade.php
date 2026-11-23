@extends('layouts.app')
@section('title', 'Accès refusé')
@section('content')
<div class="container page">
    <p class="eyebrow">Erreur 403</p>
    <h1>Accès refusé</h1>
    <p class="lede">Votre compte ne permet pas d’accéder à cette page.</p>
    <a class="btn btn-primary" href="{{ route('accueil') }}">Retour à l’accueil</a>
</div>
@endsection
