<?php

namespace App\Http\Controllers;

use App\Models\Servei;
use App\Models\Reserva;

// Este controlador demostra la lectura de dades amb Eloquent ORM.
// Eloquent és el sistema de Laravel per parlar amb la base de dades
// sense escriure SQL: usem mètodes PHP i Laravel genera el SQL per nosaltres.

class HistorialDemoController extends Controller
{
    public function index()
    {
        // Servei::all() genera: SELECT * FROM serveis
        // Retorna una Col·lecció (com un array millorat) de tots els serveis.
        $serveis = Servei::all();

        // Reserva::with(['user', 'servei'])->get() usa EAGER LOADING.
        // Sense with(): Laravel faria 1 consulta per la llista + 1 per cada relació (problema N+1).
        // Amb with(): fa UNA sola consulta addicional per cada relació → molt més eficient.
        // Resultat: cada $reserva ja porta $reserva->user i $reserva->servei carregats.
        $reserves = Reserva::with(['user', 'servei'])->get();

        // Passem les dues col·leccions a la vista com a variables locals
        return view('historial-demo', [
            'serveis'  => $serveis,
            'reserves' => $reserves,
        ]);
    }
}
