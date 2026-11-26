<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Servei;
use App\Models\Reserva;
use App\Mail\AvisReservaActualitzada;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Tests de R3M6: el correu només s'envia quan l'actualització és vàlida i autoritzada.
// Mail::fake() NO envia correus de veres: els guarda en memòria per poder comprovar-los.

class ReservaCorreuTest extends TestCase
{
    // RefreshDatabase deixa la BBDD neta abans de cada test
    use RefreshDatabase;

    // Actualització vàlida del propietari → s'envia UN sol correu al seu email
    public function test_actualitzacio_valida_envia_un_unic_correu_al_destinatari(): void
    {
        // Activem el "mode fals": cap correu real, només registre
        Mail::fake();

        $user    = User::factory()->create(['email' => 'anna@example.test']);
        $servei  = Servei::factory()->create();
        $reserva = Reserva::create([
            'user_id'       => $user->id,
            'servei_id'     => $servei->id,
            'estat'         => 'Pendent',
            'fitxer_adjunt' => null,
        ]);

        // Autenticats com a propietari, canviem l'estat a Confirmada
        $resposta = $this->actingAs($user)->patch("/reserva/{$reserva->id}", [
            'servei_id' => $servei->id,
            'estat'     => 'Confirmada',
        ]);

        $resposta->assertRedirect('/historial-demo');
        $this->assertDatabaseHas('reserves', [
            'id'    => $reserva->id,
            'estat' => 'Confirmada',
        ]);

        // Exactament 1 correu enviat en total
        Mail::assertSentCount(1);

        // I és el nostre Mailable, adreçat a l'usuari, amb el nou estat
        Mail::assertSent(AvisReservaActualitzada::class, function ($mail) use ($user, $servei) {
            return $mail->hasTo($user->email)
                && $mail->reserva->estat === 'Confirmada';
        });
    }

    // Si la validació falla, no s'envia cap correu
    public function test_error_validacio_no_envia_cap_correu(): void
    {
        Mail::fake();

        $user    = User::factory()->create();
        $servei  = Servei::factory()->create();
        $reserva = Reserva::create([
            'user_id'       => $user->id,
            'servei_id'     => $servei->id,
            'estat'         => 'Pendent',
            'fitxer_adjunt' => null,
        ]);

        // Estat que no està a la llista 'in:...' de la validació
        $resposta = $this->actingAs($user)->patch("/reserva/{$reserva->id}", [
            'servei_id' => $servei->id,
            'estat'     => 'EstatInvalid',
        ]);

        $resposta->assertSessionHasErrors('estat');

        // L'event no s'ha llançat, per tant no hi ha correu
        Mail::assertNothingSent();
    }

    // Si l'usuari no és el propietari (403), no s'envia cap correu
    public function test_acces_denegat_403_no_envia_cap_correu(): void
    {
        Mail::fake();

        $propietari  = User::factory()->create();
        $altreUsuari = User::factory()->create();
        $servei      = Servei::factory()->create();
        $reserva     = Reserva::create([
            'user_id'       => $propietari->id,
            'servei_id'     => $servei->id,
            'estat'         => 'Pendent',
            'fitxer_adjunt' => null,
        ]);

        // Autenticats com a un altre usuari: la policy ho prohibeix
        $this->actingAs($altreUsuari)->patch("/reserva/{$reserva->id}", [
            'servei_id' => $servei->id,
            'estat'     => 'Confirmada',
        ])->assertForbidden();

        // La reserva continua Pendent
        $this->assertDatabaseHas('reserves', [
            'id'    => $reserva->id,
            'estat' => 'Pendent',
        ]);

        // Gate::authorize atura abans de l'event: cap correu
        Mail::assertNothingSent();
    }
}
