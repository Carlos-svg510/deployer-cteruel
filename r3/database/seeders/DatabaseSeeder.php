<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// DatabaseSeeder és el punt d'entrada de tots els seeders.
// Quan executem 'php artisan db:seed', Laravel crida este fitxer,
// que al seu torn crida els seeders en l'ordre que definim.
// L'ORDRE IMPORTA: ServeiSeeder primer perquè ReservaSeeder el necessita.

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // $this->call() executa un seeder concret.
        // Passem un array per executar-los en ordre seqüencial.
        $this->call([
            ServeiSeeder::class,  // 1r: crea els serveis (necessaris per les reserves)
            ReservaSeeder::class, // 2n: crea usuaris i reserves (depèn dels serveis)
        ]);
    }
}
