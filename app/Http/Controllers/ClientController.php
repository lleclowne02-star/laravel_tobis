<?php

namespace App\Http\Controllers;

use App\Models\Billet;
use App\Models\Voyage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function dashboard(Request $request): View
    {
        $client = $request->user();

        return view('client.dashboard', [
            'client' => $client,
            'reservations' => $client->reservations()->count(),
            'billets' => $client->reservations()->has('billet')->count(),
            'voyages' => Voyage::prochains()->limit(4)->get(),
        ]);
    }

    public function billets(Request $request): View
    {
        $billets = Billet::whereHas('reservation', fn ($requete) => $requete->where('user_id', $request->user()->id))
            ->with('reservation.voyage.trajet')->latest('id')->paginate(12);

        return view('client.billets', compact('billets'));
    }
}
