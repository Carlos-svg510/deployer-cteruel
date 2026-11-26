<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Servei;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Els tests Feature comproven el comportament COMPLET de l'aplicació:
// simulen peticions HTTP reals i verifiquen la resposta i la BBDD.

class ReservaTest extends TestCase
{
    // RefreshDatabase deixa la BBDD neta abans de cada test
    use RefreshDatabase;

    // Test 1: es pot crear una reserva correctament (flux feliç)
    public function test_pot_crear_reserva(): void
    {
        // Usuari de prova: serà el propietari de la reserva
        $user = User::factory()->create();

        // Servei de prova (necessitem el seu id per al formulari)
        $servei = Servei::factory()->create();

        // actingAs($user) simula que $user ja ha iniciat sessió.
        // Cal perquè /reserva està protegida amb middleware('auth').
        // Ja no enviem nom_ciclista: la reserva usa l'usuari autenticat
        $resposta = $this->actingAs($user)->post('/reserva', [
            'servei_id' => $servei->id,
        ]);

        // Redirigeix a l'historial i guarda el missatge flash d'èxit
        $resposta->assertRedirect('/historial-demo');
        $resposta->assertSessionHas('success');

        // La reserva s'ha guardat a nom de l'usuari autenticat
        $this->assertDatabaseHas('reserves', [
            'servei_id' => $servei->id,
            'user_id'   => $user->id,
            'estat'     => 'Pendent',
        ]);
    }

    // Test 2: la validació rebutja dades buides
    public function test_valida_dades_buides(): void
    {
        // Cal estar autenticat; si no, el middleware redirigiria a /login
        $user = User::factory()->create();

        // Enviem el formulari completament buit
        $resposta = $this->actingAs($user)->post('/reserva', []);

        // Error de validació en l'únic camp obligatori
        $resposta->assertSessionHasErrors(['servei_id']);

        // Cap registre parcial a la BBDD
        $this->assertDatabaseCount('reserves', 0);
    }


    // Test 3: l'usuari autenticat pot veure el formulari de reserva
    public function test_pot_veure_formulari_reserva(): void
    {
        $user = User::factory()->create();

        // GET /reserva renderitza la vista, que usa route('reserva.store').
        // Si el nom de la ruta no existira, la vista llançaria un error 500.
        $this->actingAs($user)->get('/reserva')->assertStatus(200);
    }
}
