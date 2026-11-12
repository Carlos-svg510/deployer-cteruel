<?php

namespace App\Http\Controllers;

// Importem la classe Request de Laravel per poder llegir les dades de la petició HTTP
use Illuminate\Http\Request;

// Importem el nostre Servei perquè el controlador el puga usar
use App\Services\RecorregutService;

// Els Controladors (Controllers) reben la petició HTTP i decideixen QUÈ fer:
//   1. Agafen les dades de la petició (paràmetres, formularis, etc.)
//   2. Criden el Servei perquè processe la lògica
//   3. Passen el resultat a la Vista perquè el mostre a l'usuari
//
// El controlador NO hauria de tenir lògica de negoci pròpia; en delega al Servei.

class RecorregutController extends Controller
{
    /**
     * Acció principal de la ruta GET /recorregut.
     *
     * $request conté tota la informació de la petició HTTP:
     *   - paràmetres de la URL (?nom=Pere)
     *   - capçaleres, cookies, sessió, etc.
     *
     * query('nom', 'Aina') llegeix el paràmetre 'nom' de la URL.
     * Si l'usuari no n'envia cap, s'usa el valor per defecte 'Aina'.
     */
    public function index(Request $request)
    {
        // Llegim el paràmetre ?nom= de la URL; si no existeix, usem 'Aina'
        $nom = $request->query('nom', 'Aina');

        // Creem una instància del servei i li demanem les dades preparades
        // En un projecte gran, el servei s'injectaria al constructor (Dependency Injection)
        $servei = new RecorregutService();
        $dades  = $servei->prepararDades($nom);

        // view('recorregut', $dades) fa dues coses:
        //   1. Busca el fitxer resources/views/recorregut.blade.php
        //   2. Li passa les claus de $dades com a variables locals de la vista
        //      ($dades['salutacio'] es converteix en $salutacio dins del Blade)
        return view('recorregut', $dades);
    }
}
