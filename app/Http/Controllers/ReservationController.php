<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Voyage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $reservations = $request->user()->reservations()->with('voyage.trajet')->latest('id')->paginate(12);

        return view('client.reservations', compact('reservations'));
    }

    public function create(Voyage $voyage): View
    {
        abort_unless($voyage->statut === 'programme' && $voyage->date_depart->isFuture(), 404);

        return view('client.reserver', ['voyage' => $voyage->load('bus', 'trajet'), 'reference' => Str::uuid()]);
    }

    public function store(Request $request, Voyage $voyage): RedirectResponse
    {
        $donnees = $request->validate(['nombre_places' => 'required|integer|min:1', 'reference' => 'required|uuid']);

        // Le verrou empêche deux clients de prendre la dernière place en même temps.
        $reservation = DB::transaction(function () use ($request, $voyage, $donnees) {
            $depart = Voyage::lockForUpdate()->findOrFail($voyage->id);
            $existante = $request->user()->reservations()->where('voyage_id', $depart->id)->where('reference', $donnees['reference'])->first();
            if ($existante) {
                return $existante;
            }
            if ($depart->statut !== 'programme' || $depart->date_depart->isPast() || $donnees['nombre_places'] > $depart->placesDisponibles()) {
                throw ValidationException::withMessages(['nombre_places' => 'Ce nombre de places n’est plus disponible pour ce départ.']);
            }
            if (Reservation::where('reference', $donnees['reference'])->exists()) {
                throw ValidationException::withMessages(['reference' => 'Rechargez le formulaire pour créer une nouvelle réservation.']);
            }
            $centimes = (int) round($depart->prix * 100);

            return $request->user()->reservations()->create([
                'voyage_id' => $depart->id,
                'reference' => $donnees['reference'],
                'nombre_places' => $donnees['nombre_places'],
                'montant_total' => $centimes * $donnees['nombre_places'] / 100,
                'statut' => 'en_attente',
            ]);
        });

        return to_route('client.reservations.show', $reservation);
    }

    public function show(Request $request, Reservation $reservation): View
    {
        $this->verifierProprietaire($request, $reservation);

        return view('client.detail', compact('reservation'));
    }

    public function paiement(Request $request, Reservation $reservation): View
    {
        $this->verifierProprietaire($request, $reservation);

        return view('client.paiement', compact('reservation'));
    }

    public function simuler(Request $request, Reservation $reservation): RedirectResponse
    {
        $this->verifierProprietaire($request, $reservation);

        // Les trois écritures réussissent ensemble. Un deuxième clic ne crée pas un autre billet.
        DB::transaction(function () use ($reservation) {
            $reservation = Reservation::lockForUpdate()->findOrFail($reservation->id);
            if ($reservation->statut === 'confirmee') {
                return;
            }
            abort_unless($reservation->statut === 'en_attente' && $reservation->voyage->date_depart->isFuture(), 409);
            $reservation->paiement()->create([
                'montant' => $reservation->montant_total, 'methode' => 'demo', 'statut' => 'simule',
                'reference_transaction' => 'DEMO-'.$reservation->reference,
            ]);
            $reservation->billet()->create(['code_unique' => 'LB-'.Str::upper(Str::random(10)), 'statut' => 'emis']);
            $reservation->update(['statut' => 'confirmee']);
        });

        return to_route('client.billets')->with('succes', 'Simulation terminée. Votre billet de démonstration est disponible.');
    }

    public function annuler(Request $request, Reservation $reservation): RedirectResponse
    {
        $this->verifierProprietaire($request, $reservation);
        $modifiee = Reservation::whereKey($reservation->id)->where('statut', 'en_attente')->update(['statut' => 'annulee']);
        abort_unless($modifiee || $reservation->refresh()->statut === 'annulee', 409);

        return to_route('client.reservations.show', $reservation)->with('succes', 'Réservation annulée.');
    }

    private function verifierProprietaire(Request $request, Reservation $reservation): void
    {
        abort_unless($request->user()->id === $reservation->user_id, 403);
    }
}
