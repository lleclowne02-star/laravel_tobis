<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use App\Models\Voyage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransportController extends Controller
{
    public function accueil(): View
    {
        $destinations = Trajet::where('ville_depart', 'Essaouira')->orderBy('destination')->distinct()->pluck('destination');
        $prix = Voyage::prochains()->reorder()->join('trajets', 'trajets.id', '=', 'voyages.trajet_id')
            ->where('ville_depart', 'Essaouira')->groupBy('destination')
            ->select('destination')->selectRaw('MIN(prix) as tarif')->pluck('tarif', 'destination');

        // Les images illustrent trois destinations. Les tarifs viennent du programme en base.
        $cartes = [];
        foreach ([
            ['Smimou', 'smimou.jpg', 'Les collines', 'Village et collines de la région de Smimou'],
            ['Hararta', 'hararta.jpg', 'La campagne', 'Chemin de campagne bordé d’arganiers'],
            ['Sidi Kaouki', 'sidi-kaouki.jpg', 'La côte atlantique', 'Plage de sable sur la côte atlantique'],
        ] as [$nom, $image, $paysage, $alt]) {
            if ($prix->has($nom)) {
                $cartes[] = compact('nom', 'image', 'paysage', 'alt') + ['prix' => (float) $prix[$nom]];
            }
        }

        return view('accueil', ['voyages' => Voyage::prochains()->limit(4)->get()] + compact('destinations', 'cartes'));
    }

    public function horaires(Request $request): View
    {
        $filtres = $request->validate([
            'destination' => 'nullable|string|max:100',
            'depart' => 'nullable|string|max:100',
            'date' => 'nullable|date_format:Y-m-d',
        ]);
        $requete = Voyage::prochains();
        foreach (['depart' => 'ville_depart', 'destination' => 'destination'] as $champ => $colonne) {
            if (!empty($filtres[$champ])) {
                $requete->whereHas('trajet', fn ($trajet) => $trajet->where($colonne, $filtres[$champ]));
            }
        }
        if (!empty($filtres['date'])) {
            $requete->whereDate('date_depart', $filtres['date']);
        }

        return view('horaires', [
            'destinations' => Trajet::orderBy('destination')->distinct()->pluck('destination'),
            'voyages' => $requete->paginate(12)->withQueryString(),
        ]);
    }
}
