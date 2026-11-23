@extends('layouts.app')
@section('title', 'Accueil')
@section('content')
<section class="hero">
    <div class="hero-photo"></div>
    <div class="container hero-inner">
        <div class="region-label">
            <span></span> Transport régional au Maroc</div>
        <h1>Prenez la route<br>depuis <em>Essaouira.</em></h1>
        <p>Découvrez la région en bus. Consultez les horaires<br class="d-none d-md-inline"> et réservez votre place en quelques clics.</p>
    </div>
</section>
<div class="container">
    <x-recherche :destinations="$destinations" :accueil="true"/>
</div>
<section class="container home-section" id="destinations">
    <div class="section-heading">
        <div>
            <p class="eyebrow"><span></span> Depuis Essaouira</p>
            <h2>Destinations populaires</h2>
        </div>
        <a class="section-link" href="{{ route('horaires') }}">Voir les horaires</a>
    </div>
    <div class="destination-grid">
        @forelse($cartes as $carte)
            <a class="destination-card" href="{{ route('horaires', ['depart' => 'Essaouira', 'destination' => $carte['nom']]) }}">
                <img src="{{ asset('images/'.$carte['image']) }}" alt="{{ $carte['alt'] }}">
                <span class="price-tag">Dès <strong>{{ $carte['prix'] }} MAD</strong></span>
                <div class="destination-info">
                    <span class="destination-region"><x-icon name="pin" :size="14"/> {{ $carte['paysage'] }}</span>
                    <h3>{{ $carte['nom'] }}</h3>
                </div>
            </a>
        @empty
            <p class="empty-state">Les destinations seront affichées dès la programmation des prochains départs.</p>
        @endforelse
    </div>
</section>
<section class="departures-zone">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow"><span></span> Horaires de bus</p>
                <h2>Prochains départs</h2>
            </div>
            <a class="section-link" href="{{ route('horaires') }}">Tous les départs</a>
        </div>
        <x-voyages :voyages="$voyages"/>
    </div>
</section>
<section class="container services">
    <h2>Voyager avec LimaBus</h2>
    <div class="service-grid">
        <div>
            <span class="square-icon"><x-icon name="route"/></span>
            <h3>Lignes régionales</h3>
            <p>Des liaisons en bus entre Essaouira, les villages et la côte.</p>
        </div>
        <div>
            <span class="square-icon"><x-icon name="seat"/></span>
            <h3>Réservation en ligne</h3>
            <p>Choisissez votre départ et le nombre de places pour votre groupe.</p>
        </div>
        <div>
            <span class="square-icon"><x-icon name="ticket"/></span>
            <h3>Billets électroniques</h3>
            <p>Retrouvez vos billets dans votre espace personnel après confirmation.</p>
        </div>
    </div>
</section>
@endsection
