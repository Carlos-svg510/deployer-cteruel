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
    // RefreshDatabase esborra i recrea la BBDD de test abans de cada test.
    // Això garanteix que cada test comença amb la BBDD buida i neta,
    // sense que les dades d'un test afecten els altres.
    use RefreshDatabase;

    /**
     * Test 1: comprova que es pot crear una reserva correctament (flux feliç).
     *
     * Simula un usuari que omple el formulari i l'envia.
     * Verifica que:
     *   - La resposta redirigeix a /historial-demo
     *   - La sessió té el missatge d'èxit
     *   - La reserva ha quedat guardada a la BBDD
     */
    public function test_pot_crear_reserva(): void
    {
        // Guardem l'usuari per usar el seu id real (el AUTO_INCREMENT no es reinicia entre tests amb MySQL)
        $user = User::factory()->create();

        // Creem un servei de prova amb ServeiFactory
        // Necessitem l'id real per enviar-lo al formulari
        $servei = Servei::factory()->create();

        // $this->post() simula un enviament de formulari POST a /reserva
        // És com si l'usuari fes clic al botó "Confirmar reserva"
        $resposta = $this->post('/reserva', [
            'nom_ciclista' => 'Prova',
            'servei_id'    => $servei->id,
        ]);

        // assertRedirect verifica que el servidor ha respost amb un redirect (codi 302)
        // cap a /historial-demo, tal com fa el nostre ReservaController
        $resposta->assertRedirect('/historial-demo');

        // assertSessionHas comprova que la sessió conté la clau 'success'
        // Això significa que el redirect()->with('success', '...') ha funcionat
        $resposta->assertSessionHas('success');

        // assertDatabaseHas comprova que a la taula 'reserves' hi ha una fila
        // que coincideix amb les condicions de l'array.
        // Comprova que la reserva s'ha guardat realment a la BBDD.
        $this->assertDatabaseHas('reserves', [
            'servei_id' => $servei->id,
            // Usem $user->id en lloc de 1 perquè el AUTO_INCREMENT de MySQL
            // no es reinicia entre tests i l'id real pot no ser 1
            'user_id'   => $user->id,
            'estat'     => 'Pendent',
        ]);
    }

    /**
     * Test 2: comprova que la validació rebutja dades buides.
     *
     * Simula un usuari que envia el formulari sense omplir cap camp.
     * Verifica que Laravel torna errors de validació per als camps obligatoris.
     */
    public function test_valida_dades_buides(): void
    {
        // Enviem el formulari completament buit (sense cap camp)
        $resposta = $this->post('/reserva', []);

        // assertSessionHasErrors comprova que la sessió conté errors de validació
        // per als camps indicats. Això significa que validate() ha rebutjat les dades
        // i Laravel ha tornat a l'usuari al formulari amb els missatges d'error.
        $resposta->assertSessionHasErrors(['nom_ciclista', 'servei_id']);

        // assertDatabaseCount comprova que la taula 'reserves' té exactament 0 files.
        // Demostra que una petició invàlida NO deixa cap registre parcial a la BBDD.
        $this->assertDatabaseCount('reserves', 0);
    }
}
