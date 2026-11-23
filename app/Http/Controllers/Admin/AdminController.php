<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Voyage;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', ['statistiques' => [
            'Bus' => Bus::count(), 'Départs' => Voyage::count(),
            'Réservations' => Reservation::count(), 'Clients' => User::where('role', 'client')->count(),
        ]]);
    }

    public function reservations(): View
    {
        return view('admin.reservations', [
            'reservations' => Reservation::with('user', 'voyage.trajet')->latest('id')->paginate(15),
        ]);
    }
}
