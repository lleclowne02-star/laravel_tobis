@extends('layouts.espace')
@section('title', 'Réserver un voyage')
@section('espace')
<h1>Réserver un voyage</h1>
<div class="panel mt-3" style="max-width: 680px">
    <h2>{{ $voyage->trajet->ville_depart }} – {{ $voyage->trajet->destination }}</h2>
    <dl>
        <dt>Départ</dt>
        <dd>{{ $voyage->date_depart->format('d/m/Y à H:i') }}</dd>
        <dt>Bus</dt>
        <dd>{{ $voyage->bus->categorie }}</dd>
        <dt>Tarif par place</dt>
        <dd><x-prix :montant="$voyage->prix"/></dd>
        <dt>Places disponibles</dt>
        <dd>{{ $voyage->placesDisponibles() }}</dd>
    </dl>
    @if($voyage->placesDisponibles() > 0)
        <form class="form-stack" method="post" action="{{ route('client.reservations.store', $voyage) }}">
            @csrf
            <input type="hidden" name="reference" value="{{ $reference }}">
            <div>
                <label for="nombre_places">Nombre de places</label>
                <input type="number" class="form-control" id="nombre_places" name="nombre_places" data-prix-centimes="{{ round($voyage->prix * 100) }}" min="1" max="{{ $voyage->placesDisponibles() }}" value="{{ old('nombre_places', 1) }}" required>
            </div>
            <p class="mb-0">Total : <strong id="montant" aria-live="polite"><x-prix :montant="$voyage->prix"/></strong></p>
            <button class="btn btn-primary">Confirmer la réservation</button>
        </form>
    @else
        <p>Ce départ est complet. <a href="{{ route('horaires') }}">Choisir un autre horaire</a></p>
    @endif
</div>
@endsection
