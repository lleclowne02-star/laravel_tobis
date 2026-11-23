@props(['reservations', 'admin' => false])
<div class="table-shell table-responsive">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th>Réservation</th>
                @if($admin)
                    <th>Client</th>
                @endif
                <th>Voyage</th>
                <th>Places</th>
                <th>Total</th>
                <th>Statut</th>
                @unless($admin)
                    <th><span class="visually-hidden">Détails</span></th>
                @endunless
            </tr>
        </thead>
        <tbody>
            @forelse($reservations as $reservation)
                <tr>
                    <td>Nº {{ $reservation->id }}</td>
                    @if($admin)
                        <td>{{ $reservation->user->name }}<small>{{ $reservation->user->email }}</small>
                        </td>
                    @endif
                    <td>{{ $reservation->voyage->trajet->ville_depart }} – {{ $reservation->voyage->trajet->destination }}<small>{{ $reservation->voyage->date_depart->format('d/m/Y · H:i') }}</small>
                    </td>
                    <td>{{ $reservation->nombre_places }}</td>
                    <td class="money"><x-prix :montant="$reservation->montant_total"/></td>
                    <td>
                        <x-statut :statut="$reservation->statut"/></td>
                    @unless($admin)
                        <td>
                            <a href="{{ route('client.reservations.show', $reservation) }}">Détails</a>
                        </td>
                    @endunless
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">Aucune réservation pour le moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>{{ $reservations->links() }}
