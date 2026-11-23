@extends('layouts.espace')
@section('title', 'Mes billets')
@section('espace')
<h1>Mes billets</h1>
<div class="tickets mt-4">
    @forelse($billets as $billet)
        <article class="panel">
            <p class="eyebrow"><x-icon name="ticket"/> Billet électronique</p>
            <h2>{{ $billet->reservation->voyage->trajet->ville_depart }} – {{ $billet->reservation->voyage->trajet->destination }}</h2>
            <dl>
                <dt>Passager</dt>
                <dd>{{ auth()->user()->name }}</dd>
                <dt>Départ</dt>
                <dd>{{ $billet->reservation->voyage->date_depart->format('d/m/Y à H:i') }}</dd>
                <dt>Réservation</dt>
                <dd>
                    <a href="{{ route('client.reservations.show', $billet->reservation) }}">Nº {{ $billet->reservation_id }}</a>
                </dd>
                <dt>Places</dt>
                <dd>{{ $billet->reservation->nombre_places }}</dd>
                <dt>Billet</dt>
                <dd>{{ $billet->code_unique }}</dd>
            </dl>
            <div class="qr-placeholder">Emplacement du futur QR code</div>
        </article>
    @empty
        <div class="panel">
            <h2>Aucun billet pour le moment</h2>
            <p>Votre billet apparaîtra ici après le paiement de démonstration.</p>
            <a href="{{ route('client.reservations.index') }}">Voir mes réservations</a>
        </div>
    @endforelse
</div>
{{ $billets->links() }}
@endsection
