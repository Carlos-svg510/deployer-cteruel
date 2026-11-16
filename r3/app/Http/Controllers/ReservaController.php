<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servei;
use App\Models\Reserva;

// Este controlador gestiona el FORMULARI DE RESERVA (R3M3).
// Té dos mètodes que corresponen a les dues rutes del formulari:
//   create() → mostra el formulari (GET)
//   store()  → processa l'enviament del formulari (POST)

class ReservaController extends Controller
{
    /**
     * Mostra el formulari de nova reserva.
     * Correspon a: GET /reserva
     */
    public function create()
    {
        // Servei::all() fa un SELECT * FROM serveis i retorna tots els serveis.
        // Els passem a la vista perquè el formulari puga mostrar-los en un <select>.
        $serveis = Servei::all();

        // view('reserva', compact('serveis')) busca resources/views/reserva.blade.php
        // compact('serveis') és una drecera per a ['serveis' => $serveis]
        return view('reserva', compact('serveis'));
    }

    /**
     * Processa el formulari i guarda la reserva a la BBDD.
     * Correspon a: POST /reserva
     *
     * $request conté totes les dades enviades pel formulari HTML.
     */
    public function store(Request $request)
    {
        // validate() comprova les dades del formulari ABANS de fer res.
        // Si la validació falla, Laravel torna automàticament al formulari
        // amb els errors i les dades introduïdes (sense perdre el que l'usuari ha escrit).
        $request->validate([
            // 'required' → el camp no pot estar buit
            // 'string'   → ha de ser text
            'nom_ciclista' => ['required', 'string'],

            // 'exists:serveis,id' → comprova que l'id enviat existeix a la taula 'serveis'
            // Això evita que algú envie un servei_id inventat per hackear la BBDD
            'servei_id'    => ['required', 'exists:serveis,id'],
        ]);

        // Reserva::create() insereix una fila nova a la taula 'reserves'.
        // Nota R3M3: user_id = 1 és provisional perquè encara no tenim sistema de login.
        // A R3M5 substituirem això per auth()->id() (l'usuari autenticat real).
        Reserva::create([
            'user_id'   => 1,
            'servei_id' => $request->servei_id,
            // nom_ciclista NO és a la taula reserves; l'estat resumeix la sol·licitud
            'estat'     => 'Pendent',
            'fitxer_adjunt' => null,
        ]);

        // redirect() fa una redirecció HTTP (codi 302) a una altra URL.
        // with('success', '...') guarda un MISSATGE FLASH a la sessió:
        //   - Existeix NOMÉS per a la pròxima petició (desapareix automàticament)
        //   - La vista de destinació el pot llegir amb session('success')
        return redirect('/historial-demo')
            ->with('success', 'Reserva creada correctament!');
    }
}
