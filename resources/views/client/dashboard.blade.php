@extends('layouts.espace')
@section('title', 'Mon espace')
@section('espace')
<h1>Bonjour, {{ $client->name }}</h1>
<div class="stats mt-4">
    <a class="panel stat text-decoration-none" href="{{ route('client.reservations.index') }}"><span>Mes réservations</span><strong>{{ $reservations }}</strong>
    </a>
    <a class="panel stat text-decoration-none" href="{{ route('client.billets') }}"><span>Mes billets</span><strong>{{ $billets }}</strong>
    </a>
    <div class="panel">
        <h2>Mon compte</h2>
        <p class="mb-1">{{ $client->email }}</p>
        <a href="{{ route('verification.notice') }}">Vérification de l’adresse</a>
    </div>
</div>
<div class="section-heading compact">
    <h2>Voyages disponibles</h2>
    <a href="{{ route('horaires') }}">Tous les horaires</a>
</div>
<x-voyages :voyages="$voyages"/>
@endsection
