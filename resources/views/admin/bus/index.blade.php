@extends('layouts.espace')
@section('title', 'Parc de bus')
@section('espace')
<div class="section-heading">
    <h1>Parc de bus</h1>
    <a class="btn btn-primary" href="{{ route('admin.bus.create') }}">Ajouter un bus</a>
</div>
<div class="table-shell table-responsive">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th>Immatriculation</th>
                <th>Capacité</th>
                <th>Catégorie</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bus as $element)
                <tr>
                    <td>{{ $element->immatriculation }}</td>
                    <td>{{ $element->capacite }}</td>
                    <td>{{ $element->categorie }}</td>
                    <td>
                        <x-actions-admin ressource="bus" :element="$element"/></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-state">Aucun élément enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>{{ $bus->links() }}
@endsection
