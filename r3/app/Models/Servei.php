<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Els Models d'Eloquent representen una taula de la base de dades.
// Cada instància del model = una fila de la taula.
// Laravel relaciona automàticament el model 'Servei' amb la taula 'serveis'
// (plural en minúscules). No cal especificar-ho si seguim la convenció.

class Servei extends Model
{
    // $table força Eloquent a usar 'serveis' en lloc de 'serveis' (en aquest cas coincideix,
    // però ho posem explícit per evitar sorpreses si Laravel intenta pluralitzar en anglès)
    protected $table = 'serveis';

    // $fillable protegeix contra "mass assignment".
    // Només els camps d'esta llista es poden omplir massivament
    // (p.ex. amb Servei::create($request->all())).
    // Sense $fillable, Laravel bloqueja l'assignació massiva per seguretat.
    protected $fillable = [
        'nom',
        'durada',
        'prioritat',
        'recomanacions',
    ];

    // RELACIÓ: Un Servei té moltes Reserves (1 → N)
    // hasMany significa "té molts/moltes"
    // Laravel busca la columna 'servei_id' a la taula 'reserves' per fer el JOIN
    public function reserves()
    {
        return $this->hasMany(Reserva::class);
    }
}
