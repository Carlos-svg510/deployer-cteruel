<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Servei;
use App\Models\Reserva;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Tests de manteniment (R3M4): editar, actualitzar i eliminar reserves.
// Des de R3M5 cal estar autenticat com a PROPIETARI de la reserva.

class ReservaMantenimentTest extends TestCase
{
    // RefreshDatabase deixa la BBDD neta abans de cada test
    use RefreshDatabase;

    // Auxiliar: crea usuari + servei + reserva del usuari (el propietari)
    private function crearReserva(string $estat = 'Pendent'): Reserva
    {
        $user   = User::factory()->create();
        $servei = Servei::factory()->create();

        return Reserva::create([
            'user_id'       => $user->id,
            'servei_id'     => $servei->id,
            'estat'         => $estat,
            'fitxer_adjunt' => null,
        ]);
    }

    // El component <x-estat-badge> es renderitza a les dues vistes
    public function test_component_renderitzat_en_dues_vistes(): void
    {
        $reserva = $this->crearReserva('Pendent');

        // $reserva->user és el propietari (relació belongsTo del model)
        $this->actingAs($reserva->user);

        $this->get('/historial-demo')
            ->assertStatus(200)
            ->assertSee($reserva->estat);

        $this->get("/reserva/{$reserva->id}/editar")
            ->assertStatus(200)
            ->assertSee($reserva->estat);
    }

    // PATCH actualitza la reserva (flux feliç)
    public function test_pot_actualitzar_reserva_amb_patch(): void
    {
        $reserva   = $this->crearReserva('Pendent');
        $nouServei = Servei::factory()->create();

        // Autenticats com a propietari: la policy ho permet
        $resposta = $this->actingAs($reserva->user)->patch("/reserva/{$reserva->id}", [
            'servei_id' => $nouServei->id,
            'estat'     => 'Confirmada',
        ]);

        $resposta->assertRedirect('/historial-demo');
        $resposta->assertSessionHas('success');

        $this->assertDatabaseHas('reserves', [
            'id'        => $reserva->id,
            'servei_id' => $nouServei->id,
            'estat'     => 'Confirmada',
        ]);
    }

    // Una actualització invàlida no toca la BBDD
    public function test_actualitzacio_invalida_no_modifica_bbdd(): void
    {
        $reserva = $this->crearReserva('Pendent');

        // Estat que no existeix a la regla 'in:...'
        $resposta = $this->actingAs($reserva->user)->patch("/reserva/{$reserva->id}", [
            'servei_id' => $reserva->servei_id,
            'estat'     => 'EstatInventat',
        ]);

        $resposta->assertSessionHasErrors('estat');

        // L'estat original es manté
        $this->assertDatabaseHas('reserves', [
            'id'    => $reserva->id,
            'estat' => 'Pendent',
        ]);
    }

    // Es pot eliminar una reserva pendent
    public function test_pot_eliminar_reserva_pendent_amb_delete(): void
    {
        $reserva = $this->crearReserva('Pendent');

        $resposta = $this->actingAs($reserva->user)->delete("/reserva/{$reserva->id}");

        $resposta->assertRedirect('/historial-demo');
        $resposta->assertSessionHas('success');

        // La fila ja no existeix
        $this->assertDatabaseMissing('reserves', ['id' => $reserva->id]);
    }

    // Regla de negoci: no s'elimina una reserva confirmada
    public function test_no_pot_eliminar_reserva_confirmada(): void
    {
        $reserva = $this->crearReserva('Confirmada');

        $resposta = $this->actingAs($reserva->user)->delete("/reserva/{$reserva->id}");

        // Redirigeix amb missatge d'error, no d'èxit
        $resposta->assertRedirect('/historial-demo');
        $resposta->assertSessionHas('error');

        // La reserva continua a la BBDD
        $this->assertDatabaseHas('reserves', [
            'id'    => $reserva->id,
            'estat' => 'Confirmada',
        ]);
    }

    // Un id inexistent dóna 404 (Route Model Binding)
    public function test_recurs_inexistent_retorna_404(): void
    {
        // Cal sessió iniciada; si no, el middleware redirigiria a /login abans del 404
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/reserva/9999/editar')->assertNotFound();

        $this->patch('/reserva/9999', ['servei_id' => 1, 'estat' => 'Pendent'])
            ->assertNotFound();

        $this->delete('/reserva/9999')->assertNotFound();
    }
}
