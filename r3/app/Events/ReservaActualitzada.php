<?php

namespace App\Events;

use App\Models\Reserva;

// Un Event és un "avís": diu que ha passat alguna cosa (la reserva s'ha actualitzat).
// L'event NO fa res per ell mateix; només porta les dades. Els Listeners reaccionen.

class ReservaActualitzada
{
    // El constructor rep la reserva i la guarda en una propietat pública,
    // perquè els listeners la puguen llegir amb $event->reserva
    public function __construct(public Reserva $reserva)
    {
    }
}
