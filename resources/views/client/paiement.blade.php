@extends('layouts.espace')
@section('title', 'Paiement de démonstration')
@section('espace')
<h1>Paiement de démonstration</h1>
<div class="panel mt-3" style="max-width: 680px">
    <div class="alert alert-info">
        <strong>DÉMO</strong> · Le paiement est simulé. Aucune carte bancaire n’est demandée et aucun montant n’est débité.</div>
    <h2>Réservation nº {{ $reservation->id }}</h2>
    <p>{{ $reservation->voyage->trajet->ville_depart }} – {{ $reservation->voyage->trajet->destination }}</p>
    <p>Total : <strong><x-prix :montant="$reservation->montant_total"/></strong></p>
    @if($reservation->statut === 'en_attente' && $reservation->voyage->date_depart->isFuture())
        <form method="post" action="{{ route('client.paiement.simuler', $reservation) }}">
            @csrf
            <button class="btn btn-primary">Simuler le paiement</button>
        </form>
    @else
        <p>Le paiement est fermé pour cette réservation.</p>
        <a href="{{ route('client.reservations.show', $reservation) }}">Voir la réservation</a>
    @endif
</div>
@endsection
