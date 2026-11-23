@extends('layouts.espace')
@section('title', 'Trajets')
@section('espace')
<div class="section-heading">
    <h1>Trajets</h1>
    <a class="btn btn-primary" href="{{ route('admin.trajets.create') }}">Ajouter un trajet</a>
</div>
<div class="table-shell table-responsive">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th>Ville de départ</th>
                <th>Destination</th>
                <th>Distance (km)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($trajets as $element)
                <tr>
                    <td>{{ $element->ville_depart }}</td>
                    <td>{{ $element->destination }}</td>
                    <td>{{ $element->distance_km }}</td>
                    <td>
                        <x-actions-admin ressource="trajets" :element="$element"/></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-state">Aucun élément enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>{{ $trajets->links() }}
@endsection
