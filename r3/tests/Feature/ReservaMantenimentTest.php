<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Servei;
use App\Models\Reserva;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Tests de manteniment per al R3M4: editar, actualitzar i eliminar reserves.
// Cada test usa RefreshDatabase per partir d'una BBDD neta.

class ReservaMantenimentTest extends TestCase
{
    // RefreshDatabase garanteix que cada test comença amb la BBDD buida.
    // Sense això, les dades creades en un test podrien interferir en els altres.
    use RefreshDatabase;

    // Mètode auxiliar privat: crea les dades mínimes necessàries per als tests.
    // Evita repetir les mateixes 3 línies en cada test (principi DRY: Don't Repeat Yourself).
    private function crearReserva(string $estat = 'Pendent'): Reserva
    {
        // Guardem l'usuari creat per usar el seu id real (evita problemes amb AUTO_INCREMENT)
        $user   = User::factory()->create();
        $servei = Servei::factory()->create();

        return Reserva::create([
            'user_id'       => $user->id,
            'servei_id'     => $servei->id,
            'estat'         => $estat,
            'fitxer_adjunt' => null,
        ]);
    }

    /**
     * Comprova que el component <x-estat-badge> es renderitza correctament
     * tant a /historial-demo com a /reserva/{id}/editar.
     * Un component que falla llançaria un error 500 en lloc d'un 200.
     */
    public function test_component_renderitzat_en_dues_vistes(): void
    {
        $reserva = $this->crearReserva('Pendent');

        // assertStatus(200) comprova que la pàgina carrega sense errors
        // assertSee() comprova que el text apareix en algun lloc del HTML retornat
        $this->get('/historial-demo')
            ->assertStatus(200)
            ->assertSee($reserva->estat);

        // Comprovem també la vista d'edició amb el component injectat
        $this->get("/reserva/{$reserva->id}/editar")
            ->assertStatus(200)
            ->assertSee($reserva->estat);
    }

    /**
     * Comprova que es pot actualitzar una reserva amb PATCH (flux feliç).
     * Envia un nou servei_id i un estat vàlid; verifica la BBDD canvia.
     */
    public function test_pot_actualitzar_reserva_amb_patch(): void
    {
        $reserva   = $this->crearReserva('Pendent');

        // Creem un segon servei per canviar la reserva
        $nouServei = Servei::factory()->create();

        // $this->patch() simula una petició PATCH (equivalent a @method('PATCH') al formulari)
        $resposta = $this->patch("/reserva/{$reserva->id}", [
            'servei_id' => $nouServei->id,
            'estat'     => 'Confirmada',
        ]);

        $resposta->assertRedirect('/historial-demo');
        $resposta->assertSessionHas('success');

        // assertDatabaseHas comprova que la fila s'ha actualitzat amb els nous valors
        $this->assertDatabaseHas('reserves', [
            'id'        => $reserva->id,
            'servei_id' => $nouServei->id,
            'estat'     => 'Confirmada',
        ]);
    }

    /**
     * Comprova que una actualització amb un estat invàlid NO modifica la BBDD.
     * La validació ha d'aturar l'execució ABANS de tocar cap dada.
     */
    public function test_actualitzacio_invalida_no_modifica_bbdd(): void
    {
        $reserva = $this->crearReserva('Pendent');

        // Enviem un estat que no existeix a la llista 'in:...' de la validació
        $resposta = $this->patch("/reserva/{$reserva->id}", [
            'servei_id' => $reserva->servei_id,
            'estat'     => 'EstatInventat',
        ]);

        // assertSessionHasErrors('estat') verifica que la validació ha fallat per al camp 'estat'
        $resposta->assertSessionHasErrors('estat');

        // La BBDD ha de conservar l'estat original 'Pendent' (res no ha canviat)
        $this->assertDatabaseHas('reserves', [
            'id'    => $reserva->id,
            'estat' => 'Pendent',
        ]);
    }

    /**
     * Comprova que es pot eliminar una reserva en estat 'Pendent'.
     * Després de l'eliminació, la fila no ha d'existir a la BBDD.
     */
    public function test_pot_eliminar_reserva_pendent_amb_delete(): void
    {
        $reserva = $this->crearReserva('Pendent');

        // $this->delete() simula una petició DELETE (equivalent a @method('DELETE') al formulari)
        $resposta = $this->delete("/reserva/{$reserva->id}");

        $resposta->assertRedirect('/historial-demo');
        $resposta->assertSessionHas('success');

        // assertDatabaseMissing és el contrari d'assertDatabaseHas:
        // comprova que la fila JA NO existeix a la taula
        $this->assertDatabaseMissing('reserves', [
            'id' => $reserva->id,
        ]);
    }

    /**
     * Comprova la regla de negoci: NO es pot eliminar una reserva 'Confirmada'.
     * El controlador ha de rebutjar-ho amb un missatge d'error i deixar la fila intacta.
     */
    public function test_no_pot_eliminar_reserva_confirmada(): void
    {
        $reserva = $this->crearReserva('Confirmada');

        $resposta = $this->delete("/reserva/{$reserva->id}");

        // Ha de redirigir però amb 'error' (no 'success') a la sessió
        $resposta->assertRedirect('/historial-demo');
        $resposta->assertSessionHas('error');

        // La reserva ha de continuar existint a la BBDD (no s'ha esborrat)
        $this->assertDatabaseHas('reserves', [
            'id'    => $reserva->id,
            'estat' => 'Confirmada',
        ]);
    }

    /**
     * Comprova que les rutes amb un ID inexistent retornen 404.
     * Gràcies a Route Model Binding, Laravel fa açò automàticament sense
     * que hàgem d'escriure cap comprovació manual al controlador.
     */
    public function test_recurs_inexistent_retorna_404(): void
    {
        // assertNotFound() és equivalent a assertStatus(404)
        // Usem un id molt gran (9999) que amb tota seguretat no existirà a la BBDD de test
        $this->get('/reserva/9999/editar')
            ->assertNotFound();

        $this->patch('/reserva/9999', ['servei_id' => 1, 'estat' => 'Pendent'])
            ->assertNotFound();

        $this->delete('/reserva/9999')
            ->assertNotFound();
    }
}
