@extends('layouts.app')
@section('title', 'Page introuvable')
@section('content')
<div class="container page">
    <p class="eyebrow">Erreur 404</p>
    <h1>Page introuvable</h1>
    <p class="lede">Cette page ou ce départ est introuvable.</p>
    <a class="btn btn-primary" href="{{ route('accueil') }}">Retour à l’accueil</a>
</div>
@endsection
