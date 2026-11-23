@extends('layouts.app')
@section('title', 'Action indisponible')
@section('content')
<div class="container page">
    <p class="eyebrow">Erreur 409</p>
    <h1>Action indisponible</h1>
    <p class="lede">Le statut de cette réservation a changé. Consultez votre espace pour la retrouver.</p>
    <a class="btn btn-primary" href="{{ route('accueil') }}">Retour à l’accueil</a>
</div>
@endsection
