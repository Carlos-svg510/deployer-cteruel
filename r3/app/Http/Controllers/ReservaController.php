<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servei;
use App\Models\Reserva;
use App\Models\User;

// Este controlador gestiona totes les operacions CRUD sobre Reserva.
// R3M3: create() i store()   → crear reserva
// R3M4: edit(), update(), destroy() → editar, actualitzar i eliminar

class ReservaController extends Controller
{
    // Mostra el formulari de nova reserva. Correspon a: GET /reserva
    public function create()
    {
        // Servei::all() fa SELECT * FROM serveis; els passem al <select>
        $serveis = Servei::all();
        return view('reserva', compact('serveis'));
    }

    // Processa el formulari i guarda la nova reserva. Correspon a: POST /reserva
    public function store(Request $request)
    {
        // validate() atura l'execució si les dades no compleixen les regles.
        // Si falla, Laravel torna al formulari amb els errors automàticament.
        $request->validate([
            'nom_ciclista' => ['required', 'string'],
            // exists:serveis,id → comprova que l'id existeix a la taula 'serveis'
            'servei_id'    => ['required', 'exists:serveis,id'],
        ]);

        // Creem la reserva.
        // User::query()->value('id') retorna l'id del primer usuari existent a la BBDD.
        // Més robust que hardcodejar 1: funciona tant en local com en tests amb MySQL,
        // on el AUTO_INCREMENT no es reinicia entre tests.
        Reserva::create([
            'user_id'       => User::query()->value('id'),
            'servei_id'     => $request->servei_id,
            'estat'         => 'Pendent',
            'fitxer_adjunt' => null,
        ]);

        return redirect('/historial-demo')
            ->with('success', 'Reserva creada correctament!');
    }

    // ── R3M4 ─────────────────────────────────────────────────────────────────

    /**
     * Mostra el formulari d'edició d'una reserva existent.
     * Correspon a: GET /reserva/{reserva}/editar
     *
     * Route Model Binding: Laravel injecta automàticament l'objecte Reserva
     * corresponent a l'id de la URL. Si no existeix, retorna 404 automàticament.
     */
    public function edit(Reserva $reserva)
    {
        // Necessitem els serveis per al <select> del formulari d'edició
        $serveis = Servei::all();

        // Passem tant la reserva actual com la llista de serveis a la vista
        return view('reserva-editar', compact('reserva', 'serveis'));
    }

    /**
     * Actualitza les dades d'una reserva. Correspon a: PATCH /reserva/{reserva}
     *
     * PATCH s'usa per a actualitzacions parcials (no cal enviar tots els camps).
     * Els navegadors no suporten PATCH de forma nativa; Blade usa @method('PATCH')
     * per simular-ho amb un camp ocult _method.
     */
    public function update(Request $request, Reserva $reserva)
    {
        $request->validate([
            'servei_id' => ['required', 'exists:serveis,id'],
            // in: llista els valors permesos; qualsevol altre valor serà rebutjat
            'estat'     => ['required', 'in:Pendent,Confirmada,Cancel·lada'],
        ]);

        // $reserva->update() fa un UPDATE SQL només amb els camps indicats
        $reserva->update([
            'servei_id' => $request->servei_id,
            'estat'     => $request->estat,
        ]);

        return redirect('/historial-demo')
            ->with('success', 'Reserva actualitzada correctament!');
    }

    /**
     * Elimina una reserva. Correspon a: DELETE /reserva/{reserva}
     *
     * REGLA DE NEGOCI: no es pot eliminar una reserva ja confirmada.
     * Això evita perdre reserves que ja s'han compromès amb l'usuari.
     */
    public function destroy(Reserva $reserva)
    {
        // str_contains() comprova si l'estat conté la paraula 'Confirm'
        if (str_contains($reserva->estat, 'Confirm')) {
            // Redirigim amb un missatge d'error (flash); NO esborrem res
            return redirect('/historial-demo')
                ->with('error', 'No es pot eliminar una reserva ja confirmada.');
        }

        // Si no és confirmada, l'esborrem definitivament de la BBDD
        $reserva->delete();

        return redirect('/historial-demo')
            ->with('success', 'Reserva eliminada correctament!');
    }
}
