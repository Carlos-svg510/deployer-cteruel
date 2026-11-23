<?php

namespace App\Policies;

use App\Models\Reserva;
use App\Models\User;

// Una Policy decideix QUI pot fer QUÈ sobre un model (autorització).
// Laravel la associa sola a Reserva pel nom (Reserva → ReservaPolicy).
// Autenticació = "qui ets?"  ·  Autorització = "què pots fer?"

class ReservaPolicy
{
    // Només el propietari de la reserva la pot editar/actualitzar
    public function update(User $user, Reserva $reserva): bool
    {
        // true si l'usuari connectat és el dueño de la reserva
        return $user->id === $reserva->user_id;
    }

    // Només el propietari de la reserva la pot eliminar
    public function delete(User $user, Reserva $reserva): bool
    {
        return $user->id === $reserva->user_id;
    }
}
