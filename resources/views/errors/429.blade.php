@extends('layouts.app')
@section('title', 'Trop de tentatives')
@section('content')
<div class="container page">
    <p class="eyebrow">Erreur 429</p>
    <h1>Trop de tentatives</h1>
    <p class="lede">Patientez une minute avant de réessayer.</p>
    <a class="btn btn-primary" href="{{ route('accueil') }}">Retour à l’accueil</a>
</div>
@endsection
