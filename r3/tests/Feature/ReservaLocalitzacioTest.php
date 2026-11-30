<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Servei;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Tests de R3M7: el flux de reserva funciona en dos idiomes (ca i es).
// Comprovem el títol, el botó, l'error de validació, el missatge d'èxit i la BBDD.

class ReservaLocalitzacioTest extends TestCase
{
    // RefreshDatabase deixa la BBDD neta abans de cada test
    use RefreshDatabase;

    // Flux complet en VALENCIÀ
    public function test_flux_localitzat_en_valencia(): void
    {
        // setLocale('ca') fa que __() busque els textos a lang/ca/
        app()->setLocale('ca');

        $user   = User::factory()->create();
        $servei = Servei::factory()->create();

        // Autenticats (les rutes de reserva estan protegides amb auth)
        $this->actingAs($user);

        // 1) El formulari mostra el títol i el botó en valencià
        $this->get('/reserva')
            ->assertStatus(200)
            ->assertSee('Nova Reserva')
            ->assertSee('Confirmar reserva');

        // 2) POST buit → error de validació traduït i cap reserva guardada
        $this->post('/reserva', [])
            ->assertSessionHasErrors(['servei_id' => 'Has de seleccionar un servei obligatòriament.']);
        $this->assertDatabaseCount('reserves', 0);

        // 3) POST vàlid → redirecció, missatge d'èxit traduït i 1 reserva a la BBDD
        $this->post('/reserva', ['servei_id' => $servei->id])
            ->assertRedirect('/historial-demo')
            ->assertSessionHas('success', 'Reserva creada correctament!');
        $this->assertDatabaseCount('reserves', 1);
    }

    // Flux complet en CASTELLÀ
    public function test_flux_localitzat_en_castella(): void
    {
        // setLocale('es') fa que __() busque els textos a lang/es/
        app()->setLocale('es');

        $user   = User::factory()->create();
        $servei = Servei::factory()->create();

        $this->actingAs($user);

        // 1) El formulari mostra el títol i el botó en castellà
        $this->get('/reserva')
            ->assertStatus(200)
            ->assertSee('Nueva Reserva')
            ->assertSee('Confirmar reserva');

        // 2) POST buit → error de validació en castellà i cap reserva guardada
        $this->post('/reserva', [])
            ->assertSessionHasErrors(['servei_id' => 'Debes seleccionar un servicio obligatoriamente.']);
        $this->assertDatabaseCount('reserves', 0);

        // 3) POST vàlid → redirecció, missatge d'èxit en castellà i 1 reserva a la BBDD
        $this->post('/reserva', ['servei_id' => $servei->id])
            ->assertRedirect('/historial-demo')
            ->assertSessionHas('success', '¡Reserva creada correctamente!');
        $this->assertDatabaseCount('reserves', 1);
    }
}
