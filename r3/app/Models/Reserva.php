<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// El model Reserva representa una fila de la taula 'reserves'.
// Té relacions amb User (qui fa la reserva) i Servei (quin servei reserva).

class Reserva extends Model
{
    // $table força Eloquent a usar 'reserves' en lloc de 'reservas' (plural anglès per defecte)
    protected $table = 'reserves';

    // Camps que es poden omplir massivament (assignació massiva segura)
    protected $fillable = [
        'user_id',
        'servei_id',
        'estat',
        'fitxer_adjunt',
    ];

    // RELACIÓ: Una Reserva pertany a un User (N → 1)
    // belongsTo significa "pertany a"
    // Laravel busca la columna 'user_id' en esta taula per fer el JOIN amb 'users'
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // RELACIÓ: Una Reserva pertany a un Servei (N → 1)
    // Laravel busca la columna 'servei_id' en esta taula per fer el JOIN amb 'serveis'
    public function servei()
    {
        return $this->belongsTo(Servei::class);
    }
}
