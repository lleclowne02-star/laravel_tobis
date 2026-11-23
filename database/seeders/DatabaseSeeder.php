<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\Trajet;
use App\Models\User;
use App\Models\Voyage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /** Les comptes de présentation et les horaires fictifs sont réservés au développement. */
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            return;
        }

        $comptes = DB::transaction(function () {
            $comptes = [];
            foreach (['client' => 'Salma El Amrani', 'admin' => 'Administration LimaBus'] as $role => $nom) {
                $email = $role.'@limabus.test';
                if (User::where('email', $email)->exists()) {
                    continue;
                }
                $motDePasse = Str::password(18, symbols: false);
                $utilisateur = new User(['name' => $nom, 'email' => $email, 'password' => $motDePasse]);
                $utilisateur->role = $role;
                $utilisateur->save();
                $comptes[$email] = $motDePasse;
            }

            $lignes = [
                ['Smimou', 42, 18, '07:30', 'LB-101', 48, 'Confort'],
                ['Hararta', 32, 12, '09:00', 'LB-102', 32, 'Standard'],
                ['Sidi Kaouki', 25, 15, '10:15', 'LB-103', 40, 'Confort'],
            ];
            foreach ($lignes as [$destination, $distance, $prix, $heure, $numero, $capacite, $categorie]) {
                $bus = Bus::firstOrCreate(['immatriculation' => $numero], ['capacite' => $capacite, 'categorie' => $categorie]);
                $trajet = Trajet::firstOrCreate(['ville_depart' => 'Essaouira', 'destination' => $destination], ['distance_km' => $distance]);
                for ($jour = 0; $jour < 15; $jour++) {
                    $date = today()->addDays($jour)->setTimeFromTimeString($heure);
                    Voyage::firstOrCreate(['bus_id' => $bus->id, 'date_depart' => $date], [
                        'trajet_id' => $trajet->id, 'prix' => $prix, 'statut' => 'programme',
                    ]);
                }
            }

            return $comptes;
        });

        foreach ($comptes as $email => $motDePasse) {
            $this->command?->info("Compte local créé — {$email} / {$motDePasse}");
        }
    }
}
