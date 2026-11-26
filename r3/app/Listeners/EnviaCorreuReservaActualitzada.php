<?php

namespace App\Listeners;

use App\Events\ReservaActualitzada;
use App\Mail\AvisReservaActualitzada;
use Illuminate\Support\Facades\Mail;

// Un Listener "escolta" un Event i fa una acció quan passa.
// Laravel el detecta sol pel tipus del paràmetre de handle() (ReservaActualitzada).

class EnviaCorreuReservaActualitzada
{
    // handle() s'executa cada vegada que es llança l'event ReservaActualitzada
    public function handle(ReservaActualitzada $event): void
    {
        // loadMissing carrega user i servei només si encara no estaven carregats
        $event->reserva->loadMissing(['user', 'servei']);

        // El destinatari és l'email del propietari de la reserva
        $destinatari = $event->reserva->user->email;

        // Mail::to(...)->send(...) envia el correu (amb el driver de MAIL_MAILER, ací 'log')
        Mail::to($destinatari)->send(new AvisReservaActualitzada($event->reserva));
    }
}
