@extends('layouts.espace')
@section('title', 'Départs')
@section('espace')
<div class="section-heading">
    <h1>Départs</h1>
    <a class="btn btn-primary" href="{{ route('admin.voyages.create') }}">Ajouter un départ</a>
</div>
<div class="table-shell table-responsive">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th>Trajet</th>
                <th>Départ</th>
                <th>Bus</th>
                <th>Prix</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($voyages as $element)
                <tr>
                    <td>{{ $element->trajet->ville_depart." – ".$element->trajet->destination }}</td>
                    <td>{{ $element->date_depart->format('d/m/Y à H:i') }}</td>
                    <td>{{ $element->bus->immatriculation }}</td>
                    <td><x-prix :montant="$element->prix"/></td>
                    <td>{{ $element->statut === 'programme' ? 'Programmé' : 'Annulé' }}</td>
                    <td>
                        <x-actions-admin ressource="voyages" :element="$element"/></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">Aucun élément enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>{{ $voyages->links() }}
@endsection
