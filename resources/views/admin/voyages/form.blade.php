@extends('layouts.espace')
@section('title', $voyage->exists ? 'Modifier un départ' : 'Ajouter un départ')
@section('espace')
<h1>{{ $voyage->exists ? 'Modifier un départ' : 'Ajouter un départ' }}</h1>
<form class="panel form-stack mt-3" style="max-width: 680px" method="post" action="{{ $voyage->exists ? route('admin.voyages.update', $voyage) : route('admin.voyages.store') }}">
    @csrf
    @if($voyage->exists) @method('PUT') @endif
    <div>
        <label for="trajet_id">Trajet</label>
        <select id="trajet_id" name="trajet_id" class="form-select" required>
            <option value="">Choisir un trajet</option>
            @foreach($trajets as $trajet)
                <option value="{{ $trajet->id }}" @selected(old('trajet_id', $voyage->trajet_id) == $trajet->id)>{{ $trajet->ville_depart }} – {{ $trajet->destination }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="bus_id">Bus</label>
        <select id="bus_id" name="bus_id" class="form-select" required>
            <option value="">Choisir un bus</option>
            @foreach($bus as $vehicule)
                <option value="{{ $vehicule->id }}" @selected(old('bus_id', $voyage->bus_id) == $vehicule->id)>{{ $vehicule->immatriculation }} · {{ $vehicule->categorie }} · {{ $vehicule->capacite }} places</option>
            @endforeach
        </select>
    </div>
    <x-champ nom="date_depart" label="Date et heure du départ" type="datetime-local" :valeur="$voyage->date_depart?->format('Y-m-d\TH:i')"/>
    <x-champ nom="prix" label="Prix par place (MAD)" type="number" :valeur="$voyage->prix" min="0.01" max="999999.99" step="0.01"/>
    <div>
        <label for="statut">Statut</label>
        <select id="statut" name="statut" class="form-select">
            <option value="programme">Programmé</option>
            <option value="annule" @selected(old('statut', $voyage->statut) === 'annule')>Annulé</option>
        </select>
    </div>
    <div class="action-group">
        <button class="btn btn-primary">Enregistrer</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.voyages.index') }}">Retour à la liste</a>
    </div>
</form>
@endsection
