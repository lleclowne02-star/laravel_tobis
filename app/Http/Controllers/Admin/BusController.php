<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BusController extends Controller
{
    public function index(): View
    {
        return view('admin.bus.index', ['bus' => Bus::orderBy('immatriculation')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.bus.form', ['bus' => new Bus]);
    }

    public function edit(Bus $bus): View
    {
        return view('admin.bus.form', compact('bus'));
    }

    public function store(Request $request): RedirectResponse
    {
        Bus::create($this->valider($request));

        return to_route('admin.bus.index')->with('succes', 'Bus ajouté.');
    }

    public function update(Request $request, Bus $bus): RedirectResponse
    {
        $donnees = $this->valider($request, $bus);
        DB::transaction(function () use ($bus, $donnees) {
            $bus = Bus::lockForUpdate()->findOrFail($bus->id);
            if ($donnees['capacite'] < $bus->capacite && $bus->voyages()->exists()) {
                throw ValidationException::withMessages(['capacite' => 'Ce bus est affecté à un départ. Sa capacité ne peut plus être réduite.']);
            }
            $bus->update($donnees);
        });

        return to_route('admin.bus.index')->with('succes', 'Bus modifié.');
    }

    public function destroy(Bus $bus): RedirectResponse
    {
        DB::transaction(function () use ($bus) {
            $bus = Bus::lockForUpdate()->findOrFail($bus->id);
            if ($bus->voyages()->exists()) {
                throw ValidationException::withMessages(['bus' => 'Ce bus est utilisé par un départ.']);
            }
            $bus->delete();
        });

        return to_route('admin.bus.index')->with('succes', 'Bus supprimé.');
    }

    private function valider(Request $request, ?Bus $bus = null): array
    {
        return $request->validate([
            'immatriculation' => ['required', 'string', 'max:40', Rule::unique('bus')->ignore($bus)],
            'capacite' => 'required|integer|between:1,200',
            'categorie' => 'required|string|max:80',
        ]);
    }
}
