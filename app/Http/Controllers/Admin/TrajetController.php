<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trajet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TrajetController extends Controller
{
    public function index(): View
    {
        return view('admin.trajets.index', ['trajets' => Trajet::orderBy('ville_depart')->orderBy('destination')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.trajets.form', ['trajet' => new Trajet]);
    }

    public function edit(Trajet $trajet): View
    {
        return view('admin.trajets.form', compact('trajet'));
    }

    public function store(Request $request): RedirectResponse
    {
        Trajet::create($this->valider($request));

        return to_route('admin.trajets.index')->with('succes', 'Trajet ajouté.');
    }

    public function update(Request $request, Trajet $trajet): RedirectResponse
    {
        $donnees = $this->valider($request, $trajet);
        DB::transaction(function () use ($trajet, $donnees) {
            $trajet = Trajet::lockForUpdate()->findOrFail($trajet->id);
            $trajet->fill($donnees);
            if ($trajet->isDirty(['ville_depart', 'destination']) && $trajet->voyages()->exists()) {
                throw ValidationException::withMessages(['trajet' => 'Un départ utilise déjà ces villes. Créez un autre trajet pour un nouvel itinéraire.']);
            }
            $trajet->save();
        });

        return to_route('admin.trajets.index')->with('succes', 'Trajet modifié.');
    }

    public function destroy(Trajet $trajet): RedirectResponse
    {
        DB::transaction(function () use ($trajet) {
            $trajet = Trajet::lockForUpdate()->findOrFail($trajet->id);
            if ($trajet->voyages()->exists()) {
                throw ValidationException::withMessages(['trajet' => 'Ce trajet est utilisé par un départ.']);
            }
            $trajet->delete();
        });

        return to_route('admin.trajets.index')->with('succes', 'Trajet supprimé.');
    }

    private function valider(Request $request, ?Trajet $trajet = null): array
    {
        return $request->validate([
            'ville_depart' => 'bail|required|string|max:100',
            'destination' => ['bail', 'required', 'string', 'max:100', 'different:ville_depart',
                Rule::unique('trajets')->where('ville_depart', $request->string('ville_depart')->toString())->ignore($trajet)],
            'distance_km' => 'required|integer|between:1,5000',
        ]);
    }
}
