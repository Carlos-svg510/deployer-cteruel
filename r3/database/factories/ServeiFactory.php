<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

// Una Factory genera dades falses per als tests.
// Gràcies a faker (inclòs a Laravel), podem crear models de prova
// sense haver d'escriure dades a mà cada vegada.

class ServeiFactory extends Factory
{
    public function definition(): array
    {
        // fake() genera dades aleatòries realistes.
        // En cada test, crea un servei diferent sense repetir-se.
        return [
            'nom'           => fake()->words(2, true),   // Ex: "control biomecànic"
            'durada'        => fake()->randomElement(['30 minuts', '1 hora', '2 hores']),
            'prioritat'     => fake()->randomElement(['Alta', 'Normal', 'Baixa']),
            'recomanacions' => fake()->sentence(),        // Frase aleatòria
        ];
    }
}
