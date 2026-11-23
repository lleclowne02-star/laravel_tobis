<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Trajet;
use App\Models\Voyage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VoyageController extends Controller
{
    public function index(): View
    {
        return view('admin.voyages.index', ['voyages' => Voyage::with('bus', 'trajet')->orderByDesc('date_depart')->paginate(15)]);
    }

    public function create(): View
    {
        return $this->formulaire(new Voyage);
    }

    public function edit(Voyage $voyage): View
    {
        return $this->formulaire($voyage);
    }

    private function formulaire(Voyage $voyage): View
    {
        return view('admin.voyages.form', [
            'voyage' => $voyage, 'bus' => Bus::orderBy('immatriculation')->get(),
            'trajets' => Trajet::orderBy('ville_depart')->orderBy('destination')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Voyage::create($this->valider($request));

        return to_route('admin.voyages.index')->with('succes', 'Départ ajouté.');
    }

    public function update(Request $request, Voyage $voyage): RedirectResponse
    {
        $donnees = $this->valider($request, $voyage);
        DB::transaction(function () use ($voyage, $donnees) {
            $depart = $this->departModifiable($voyage);
            $depart->update($donnees);
        });

        return to_route('admin.voyages.index')->with('succes', 'Départ modifié.');
    }

    public function destroy(Voyage $voyage): RedirectResponse
    {
        DB::transaction(fn () => $this->departModifiable($voyage)->delete());

        return to_route('admin.voyages.index')->with('succes', 'Départ supprimé.');
    }

    /** Les informations figurant sur une réservation existante doivent rester cohérentes. */
    private function departModifiable(Voyage $voyage): Voyage
    {
        $depart = Voyage::lockForUpdate()->findOrFail($voyage->id);
        if ($depart->reservations()->exists()) {
            throw ValidationException::withMessages(['voyage' => 'Ce départ possède des réservations et doit rester dans l’historique.']);
        }

        return $depart;
    }

    private function valider(Request $request, ?Voyage $voyage = null): array
    {
        $donnees = $request->validate([
            'trajet_id' => 'required|integer|exists:trajets,id', 'bus_id' => 'required|integer|exists:bus,id',
            'date_depart' => 'required|date_format:Y-m-d\TH:i|after:now',
            'prix' => 'required|numeric|decimal:0,2|between:0.01,999999.99',
            'statut' => ['required', Rule::in(['programme', 'annule'])],
        ]);
        $donnees['date_depart'] = $request->date('date_depart')->format('Y-m-d H:i:s');
        if (Voyage::where('bus_id', $donnees['bus_id'])->where('date_depart', $donnees['date_depart'])
            ->when($voyage, fn ($requete) => $requete->whereKeyNot($voyage->id))->exists()) {
            throw ValidationException::withMessages(['bus_id' => 'Ce bus a déjà un départ prévu à cette heure.']);
        }

        return $donnees;
    }
}
