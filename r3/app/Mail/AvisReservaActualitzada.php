<?php

namespace App\Mail;

use App\Models\Reserva;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

// Un Mailable és una classe que representa UN correu: assumpte + vista + dades.

class AvisReservaActualitzada extends Mailable
{
    // Les propietats públiques estan disponibles automàticament a la vista del correu
    public function __construct(public Reserva $reserva)
    {
    }

    // envelope() defineix el "sobre": ací l'assumpte del correu
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Avís: la teua reserva ha sigut actualitzada',
        );
    }

    // content() diu quina vista Blade és el cos del correu
    public function content(): Content
    {
        // 'emails.reserva-actualitzada' = resources/views/emails/reserva-actualitzada.blade.php
        return new Content(
            view: 'emails.reserva-actualitzada',
        );
    }
}
