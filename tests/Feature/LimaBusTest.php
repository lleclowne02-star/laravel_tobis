<?php

namespace Tests\Feature;

use App\Models\Billet;
use App\Models\Bus;
use App\Models\Reservation;
use App\Models\Trajet;
use App\Models\User;
use App\Models\Voyage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class LimaBusTest extends TestCase
{
    use RefreshDatabase;

    private function depart(): Voyage
    {
        $bus = Bus::create(['immatriculation' => 'LB-TEST', 'capacite' => 3, 'categorie' => 'Confort']);
        $trajet = Trajet::create(['ville_depart' => 'Essaouira', 'destination' => 'Smimou', 'distance_km' => 42]);

        return Voyage::create(['bus_id' => $bus->id, 'trajet_id' => $trajet->id, 'date_depart' => today()->addDay()->setTime(9, 0), 'prix' => 18.50, 'statut' => 'programme']);
    }

    public function test_public_pages_filters_and_role_boundaries(): void
    {
        $voyage = $this->depart();
        foreach (['/', '/horaires', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/horaires?destination=Smimou&date='.today()->addDay()->toDateString())->assertSee('18,50 MAD');
        $this->get('/horaires?destination=Hararta')->assertDontSee('18,50 MAD');
        $this->get('/horaires?date='.today()->toDateString())->assertDontSee('18,50 MAD');
        foreach (['/admin/bus', '/admin/dashboard', '/client/dashboard', '/client/billets', '/client/reservations/create/'.$voyage->id] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }

        $client = User::factory()->create();
        $this->actingAs($client)->get('/admin/dashboard')->assertForbidden();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/client/dashboard')->assertForbidden();
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_registration_login_and_logout(): void
    {
        $voyage = $this->depart();
        $reservation = route('client.reservations.create', $voyage);
        $this->get($reservation)->assertRedirect(route('login'));
        $this->post('/register', [
            'name' => 'Lina', 'email' => 'lina@example.test', 'role' => 'admin',
            'password' => 'Essai-LimaBus-42', 'password_confirmation' => 'Essai-LimaBus-42',
        ])->assertRedirect($reservation);
        $client = User::firstOrFail();
        $this->assertSame('client', $client->role);
        $this->assertTrue(Hash::check('Essai-LimaBus-42', $client->password));
        $this->get('/email/verify')->assertOk();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->post('/login', ['email' => $client->email, 'password' => 'erreur'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $client->email, 'password' => 'Essai-LimaBus-42'])->assertRedirect(route('client.dashboard'));
    }

    public function test_booking_capacity_ownership_and_repeat_demo_payment(): void
    {
        $voyage = $this->depart();
        $client = User::factory()->create();
        $autre = User::factory()->create();
        $url = route('client.reservations.store', $voyage);
        $donnees = ['nombre_places' => 2, 'reference' => (string) Str::uuid(), 'montant_total' => 0];

        $this->actingAs($client)->get($url)->assertOk();
        $this->post($url, $donnees)->assertSessionHasNoErrors();
        $reservation = Reservation::firstOrFail();
        $this->assertSame(37.0, (float) $reservation->montant_total);
        $this->post($url, $donnees)->assertRedirect(route('client.reservations.show', $reservation));
        $this->assertDatabaseCount('reservations', 1);
        $this->post($url, ['nombre_places' => 2, 'reference' => (string) Str::uuid()])->assertSessionHasErrors('nombre_places');
        $paiement = route('client.paiement', $reservation);
        $details = route('client.reservations.show', $reservation);
        foreach (['/client/dashboard', '/client/reservations', $details, $paiement, '/client/billets'] as $page) {
            $this->get($page)->assertOk();
        }
        $this->actingAs($autre)->get($details)->assertForbidden();
        $this->get($paiement)->assertForbidden();
        $this->post($paiement)->assertForbidden();
        $this->patch(route('client.reservations.annuler', $reservation))->assertForbidden();
        $this->actingAs($client)->post($paiement)->assertRedirect(route('client.billets'));
        $this->post($paiement)->assertRedirect(route('client.billets'));
        $this->assertDatabaseCount('paiements', 1);
        $this->assertDatabaseCount('billets', 1);
        $this->assertSame('confirmee', $reservation->refresh()->statut);
        $code = Billet::firstOrFail()->code_unique;
        $this->get('/client/billets')->assertSee($code);
        $this->actingAs($autre)->get('/client/billets')->assertDontSee($code);
    }

    public function test_cancelled_booking_releases_its_seats(): void
    {
        $voyage = $this->depart();
        $this->actingAs(User::factory()->create())->post(route('client.reservations.store', $voyage), [
            'nombre_places' => 3, 'reference' => (string) Str::uuid(),
        ])->assertSessionHasNoErrors();
        $reservation = Reservation::firstOrFail();
        $this->assertSame(0, $voyage->placesDisponibles());
        $this->patch(route('client.reservations.annuler', $reservation))->assertRedirect();
        $this->assertSame(3, $voyage->placesDisponibles());
        $this->post(route('client.paiement', $reservation))->assertConflict();
    }

    public function test_admin_management_pages_and_crud(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        foreach (['bus', 'trajets', 'voyages'] as $ressource) {
            $this->get('/admin/'.$ressource)->assertOk();
            $this->get('/admin/'.$ressource.'/create')->assertOk();
        }
        $this->get('/admin/reservations')->assertOk();
        $bus = ['immatriculation' => 'LB-20', 'capacite' => 32, 'categorie' => 'Standard'];
        $trajet = ['ville_depart' => 'Essaouira', 'destination' => 'Hararta', 'distance_km' => 32];
        $this->post('/admin/bus', $bus)->assertSessionHasNoErrors();
        $this->post('/admin/trajets', $trajet)->assertSessionHasNoErrors();
        $busId = Bus::firstOrFail()->id;
        $trajetId = Trajet::firstOrFail()->id;
        $this->put('/admin/bus/'.$busId, array_merge($bus, ['capacite' => 40]))->assertSessionHasNoErrors();
        $this->put('/admin/trajets/'.$trajetId, array_merge($trajet, ['distance_km' => 35]))->assertSessionHasNoErrors();
        $donnees = ['trajet_id' => $trajetId, 'bus_id' => $busId, 'date_depart' => today()->addDay()->format('Y-m-d').'T08:30', 'prix' => '12.50', 'statut' => 'programme'];
        $this->post('/admin/voyages', $donnees)->assertSessionHasNoErrors();
        $voyage = Voyage::firstOrFail();
        foreach (['bus' => $busId, 'trajets' => $trajetId, 'voyages' => $voyage->id] as $nom => $id) {
            $this->get("/admin/$nom/$id/edit")->assertOk();
        }
        $this->put('/admin/voyages/'.$voyage->id, array_merge($donnees, ['prix' => 11]))->assertSessionHasNoErrors();
        $this->assertSame('11.00', $voyage->refresh()->prix);
        $this->delete('/admin/bus/'.$busId)->assertSessionHasErrors('bus');
        $this->delete('/admin/trajets/'.$trajetId)->assertSessionHasErrors('trajet');
        $this->delete('/admin/voyages/'.$voyage->id)->assertRedirect();
        $this->delete('/admin/trajets/'.$trajetId)->assertRedirect();
        $this->delete('/admin/bus/'.$busId)->assertRedirect();
        $this->assertDatabaseCount('bus', 0);
        $this->assertDatabaseCount('trajets', 0);
        $this->assertDatabaseCount('voyages', 0);
    }
}
