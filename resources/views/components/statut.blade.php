@props(['statut'])
<span class="status {{ $statut }}">{{ \App\Models\Reservation::STATUTS[$statut] ?? $statut }}</span>
