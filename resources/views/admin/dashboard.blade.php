@extends('layouts.espace')
@section('title', 'Tableau de bord administrateur')
@section('espace')
<h1>Tableau de bord</h1>
<div class="stats mt-4">
    @foreach($statistiques as $libelle => $valeur)
        <div class="card panel stat">
            <span>{{ $libelle }}</span><strong>{{ $valeur }}</strong>
        </div>
    @endforeach
</div>
@endsection
