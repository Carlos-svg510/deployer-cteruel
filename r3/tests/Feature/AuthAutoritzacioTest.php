<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Servei;
use App\Models\Reserva;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Tests de seguretat (R3M5):
//   Autenticació = "qui ets?" (login/logout, middleware auth)
//   Autorització = "què pots fer?" (ReservaPolicy → 403)

class AuthAutoritzacioTest extends TestCase
{
    // RefreshDatabase deixa la BBDD neta abans de cada test
    use RefreshDatabase;

    // Auxiliar: crea una reserva (i el seu propietari) amb dades de prova
    private function crearReserva(): Reserva
    {
        return Reserva::create([
            'user_id'       => User::factory()->create()->id,
            'servei_id'     => Servei::factory()->create()->id,
            'estat'         => 'Pendent',
            'fitxer_adjunt' => null,
        ]);
    }

    // Un convidat (sense sessió) és enviat a /login en totes les rutes protegides
    public function test_convidat_no_pot_accedir_a_rutes_protegides(): void
    {
        $reserva = $this->crearReserva();

        // Sense actingAs: ningú ha iniciat sessió
        $this->get('/reserva')->assertRedirect('/login');
        $this->post('/reserva', [])->assertRedirect('/login');
        $this->patch("/reserva/{$reserva->id}", [])->assertRedirect('/login');
        $this->delete("/reserva/{$reserva->id}")->assertRedirect('/login');
    }

    // Contrasenya dolenta: error a 'email' i continuem sense sessió
    public function test_login_incorrecte_retorna_error(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $resposta = $this->post('/login', [
            'email'    => $user->email,
            'password' => 'contrasenya-mala',
        ]);

        $resposta->assertSessionHasErrors('email');

        // assertGuest: no hi ha cap usuari autenticat
        $this->assertGuest();
    }

    // Credencials correctes: s'inicia sessió i va a l'historial
    public function test_login_correcte_inicia_sessio(): void
    {
        // Hash::make guarda la contrasenya xifrada, com al seeder
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $resposta = $this->post('/login', [
            'email'    => $user->email,
            'password' => 'password123',
        ]);

        $resposta->assertRedirect('/historial-demo');

        // assertAuthenticatedAs: la sessió pertany exactament a este usuari
        $this->assertAuthenticatedAs($user);
    }

    // El propietari SÍ pot modificar la seua reserva
    public function test_usuari_autoritzat_pot_modificar_la_seua_reserva(): void
    {
        $reserva = $this->crearReserva();

        $resposta = $this->actingAs($reserva->user)->patch("/reserva/{$reserva->id}", [
            'servei_id' => $reserva->servei_id,
            'estat'     => 'Confirmada',
        ]);

        $resposta->assertRedirect('/historial-demo');

        // El canvi s'ha guardat a la BBDD
        $this->assertDatabaseHas('reserves', [
            'id'    => $reserva->id,
            'estat' => 'Confirmada',
        ]);
    }

    // Un altre usuari rep 403 i la BBDD no canvia
    public function test_usuari_no_autoritzat_rep_403_i_no_canvia_bbdd(): void
    {
        $reserva     = $this->crearReserva();      // el propietari és $reserva->user
        $altreUsuari = User::factory()->create();  // un usuari diferent

        // Autenticats com a $altreUsuari: la policy ho ha de prohibir (403)
        $this->actingAs($altreUsuari);

        $this->get("/reserva/{$reserva->id}/editar")->assertForbidden();

        $this->patch("/reserva/{$reserva->id}", [
            'servei_id' => $reserva->servei_id,
            'estat'     => 'Cancel·lada',
        ])->assertForbidden();

        $this->delete("/reserva/{$reserva->id}")->assertForbidden();

        // La reserva continua exactament igual
        $this->assertDatabaseHas('reserves', [
            'id'        => $reserva->id,
            'user_id'   => $reserva->user_id,
            'servei_id' => $reserva->servei_id,
            'estat'     => 'Pendent',
        ]);
    }

    // Després de fer logout, les rutes protegides tornen a bloquejar-se
    public function test_logout_invalida_sessio_i_bloqueja_nou_acces(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout');

        // Ja no hi ha sessió
        $this->assertGuest();

        // Una ruta protegida torna a enviar a /login
        $this->get('/reserva')->assertRedirect('/login');
    }
}
