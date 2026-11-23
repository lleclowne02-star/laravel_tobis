@extends('layouts.espace')
@section('title', $trajet->exists ? 'Modifier un trajet' : 'Ajouter un trajet')
@section('espace')
<h1>{{ $trajet->exists ? 'Modifier un trajet' : 'Ajouter un trajet' }}</h1>
<form class="panel form-stack mt-3" style="max-width: 680px" method="post" action="{{ $trajet->exists ? route('admin.trajets.update', $trajet) : route('admin.trajets.store') }}">
    @csrf
    @if($trajet->exists) @method('PUT') @endif
    <x-champ nom="ville_depart" label="Ville de départ" type="text" :valeur="$trajet->ville_depart" maxlength="100"/>
    <x-champ nom="destination" label="Destination" type="text" :valeur="$trajet->destination" maxlength="100"/>
    <x-champ nom="distance_km" label="Distance (km)" type="number" :valeur="$trajet->distance_km" min="1" max="5000"/>
    <div class="action-group">
        <button class="btn btn-primary">Enregistrer</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.trajets.index') }}">Retour à la liste</a>
    </div>
</form>
@endsection
