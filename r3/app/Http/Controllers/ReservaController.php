<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servei;
use App\Models\Reserva;
use App\Events\ReservaActualitzada;
use Illuminate\Support\Facades\Gate;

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
        // El 2n paràmetre són missatges personalitzats, traduïts amb __() segons l'idioma actiu.
        $request->validate([
            // exists:serveis,id → comprova que l'id existeix a la taula 'serveis'
            'servei_id' => ['required', 'exists:serveis,id'],
        ], [
            'servei_id.required' => __('reserves.error_servei_required'),
            'servei_id.exists'   => __('reserves.error_servei_exists'),
        ]);

        // Creem la reserva.
        // $request->user() és l'usuari autenticat de la sessió (identitat real, ja no fixa).
        Reserva::create([
            'user_id'       => $request->user()->id,
            'servei_id'     => $request->servei_id,
            'estat'         => 'Pendent',
            'fitxer_adjunt' => null,
        ]);

        // El missatge flash també està traduït (clau del catàleg lang/xx/reserves.php)
        return redirect('/historial-demo')
            ->with('success', __('reserves.created_success'));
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
        // Gate::authorize() crida ReservaPolicy::update; si no ets el dueño → error 403
        Gate::authorize('update', $reserva);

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
        // Només el propietari pot actualitzar (ReservaPolicy::update); si no → 403
        Gate::authorize('update', $reserva);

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

        // R3M6: avisem a l'aplicació que la reserva ha canviat.
        // El listener EnviaCorreuReservaActualitzada reacciona i envia el correu.
        event(new ReservaActualitzada($reserva));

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
        // Primer comprovem el permís (ReservaPolicy::delete); si no ets el dueño → 403
        Gate::authorize('delete', $reserva);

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
