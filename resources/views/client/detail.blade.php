@extends('layouts.espace')
@section('title', 'Détail de la réservation')
@section('espace')
<h1>Réservation nº {{ $reservation->id }}</h1>
<div class="panel mt-3" style="max-width: 680px">
    <x-statut :statut="$reservation->statut"/>
    <h2 class="mt-3">{{ $reservation->voyage->trajet->ville_depart }} – {{ $reservation->voyage->trajet->destination }}</h2>
    <dl>
        <dt>Passager</dt>
        <dd>{{ auth()->user()->name }}</dd>
        <dt>Départ</dt>
        <dd>{{ $reservation->voyage->date_depart->format('d/m/Y à H:i') }}</dd>
        <dt>Nombre de places</dt>
        <dd>{{ $reservation->nombre_places }}</dd>
        <dt>Total</dt>
        <dd><x-prix :montant="$reservation->montant_total"/></dd>
    </dl>
    <div class="action-group">
        @if($reservation->statut === 'en_attente')
            @if($reservation->voyage->date_depart->isFuture())
                <a class="btn btn-primary" href="{{ route('client.paiement', $reservation) }}">Paiement de démonstration</a>
            @endif
            <form method="post" action="{{ route('client.reservations.annuler', $reservation) }}" data-confirmation="Annuler cette réservation ?">
                @csrf
                @method('PATCH')<button class="btn btn-outline-secondary">Annuler la réservation</button>
            </form>
        @elseif($reservation->statut === 'confirmee')
            <a class="btn btn-primary" href="{{ route('client.billets') }}">Voir mes billets</a>
        @endif
    </div>
</div>
@endsection
