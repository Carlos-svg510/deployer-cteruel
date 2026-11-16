<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// El model Servei representa una fila de la taula 'serveis'.
// HasFactory permet usar Servei::factory() als tests per crear dades de prova.

class Servei extends Model
{
    // HasFactory connecta el model amb ServeiFactory (es detecta automàticament pel nom)
    use HasFactory;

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

