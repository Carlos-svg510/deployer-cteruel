<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Servei;

// Un Seeder "sembra" dades inicials a la base de dades.
// S'executa amb: php artisan db:seed
// Útil per tindre dades de prova sense haver d'entrar-les manualment.

class ServeiSeeder extends Seeder
{
    // run() s'executa quan es crida el seeder
    public function run(): void
    {
        // Servei::create() insereix una fila nova a la taula 'serveis'.
        // Usem els mateixos camps que hi ha al $fillable del model.

        Servei::create([
            'nom'           => 'Estudi Biomecànic',
            'durada'        => '2 hores',
            'prioritat'     => 'Alta',
            'recomanacions' => 'Portar bicicleta neta, culot i sabatilles.',
        ]);

        Servei::create([
            'nom'           => 'Ajust de cales',
            'durada'        => '30 minuts',
            'prioritat'     => 'Baixa',
            'recomanacions' => 'Portar només les sabatilles de ciclisme.',
        ]);

        Servei::create([
            'nom'           => 'Fisioteràpia',
            'durada'        => '1 hora',
            'prioritat'     => 'Normal',
            'recomanacions' => 'Portar roba còmoda i tovallola.',
        ]);
    }
}
