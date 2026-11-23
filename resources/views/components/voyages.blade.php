@props(['voyages'])
<div class="table-shell table-responsive">
    <table class="table align-middle mb-0">
        <caption class="visually-hidden">Voyages disponibles</caption>
        <thead>
            <tr>
                <th>Trajet</th>
                <th>Départ</th>
                <th>Catégorie</th>
                <th>Places libres</th>
                <th>Prix / place</th>
                <th><span class="visually-hidden">Réservation</span></th>
            </tr>
        </thead>
        <tbody>
            @forelse($voyages as $voyage)
                <tr>
                    <td>
                        <strong>{{ $voyage->trajet->destination }}</strong>
                        <small>Depuis {{ $voyage->trajet->ville_depart }}</small>
                    </td>
                    <td>
                        <strong>{{ $voyage->date_depart->format('H:i') }}</strong>
                        <small>{{ $voyage->date_depart->translatedFormat('d M Y') }}</small>
                    </td>
                    <td>{{ $voyage->bus->categorie }}</td>
                    <td>{{ $voyage->placesDisponibles() }}</td>
                    <td class="money"><x-prix :montant="$voyage->prix"/></td>
                    <td>
                        @if($voyage->placesDisponibles() === 0)
                            <span class="status">Complet</span>
                        @elseif(auth()->user()?->role === 'admin')
                            <a href="{{ route('admin.voyages.edit', $voyage) }}">Gérer</a>
                        @else
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('client.reservations.create', $voyage) }}">Réserver</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">Aucun départ disponible pour cette recherche.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
