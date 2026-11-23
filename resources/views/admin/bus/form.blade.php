@extends('layouts.espace')
@section('title', $bus->exists ? 'Modifier un bus' : 'Ajouter un bus')
@section('espace')
<h1>{{ $bus->exists ? 'Modifier un bus' : 'Ajouter un bus' }}</h1>
<form class="panel form-stack mt-3" style="max-width: 680px" method="post" action="{{ $bus->exists ? route('admin.bus.update', $bus) : route('admin.bus.store') }}">
    @csrf
    @if($bus->exists) @method('PUT') @endif
    <x-champ nom="immatriculation" label="Immatriculation" type="text" :valeur="$bus->immatriculation" maxlength="40"/>
    <x-champ nom="capacite" label="Capacité (places)" type="number" :valeur="$bus->capacite" min="1" max="200"/>
    <x-champ nom="categorie" label="Catégorie" type="text" :valeur="$bus->categorie" maxlength="80"/>
    <div class="action-group">
        <button class="btn btn-primary">Enregistrer</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.bus.index') }}">Retour à la liste</a>
    </div>
</form>
@endsection
