<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Servei;
use App\Models\Reserva;
use Illuminate\Support\Facades\Hash;

// Aquest seeder crea usuaris de prova i reserves associades.
// IMPORTANT: ha de córrer DESPRÉS de ServeiSeeder perquè necessita
// que la taula 'serveis' ja tinga dades.

class ReservaSeeder extends Seeder
{
    public function run(): void
    {
        // Creem dos usuaris de prova amb password coneguda per als tests.
        // Hash::make() encripta la contrasenya (mai la guardem en text pla).
        $usuari1 = User::create([
            'name'     => 'Anna Martí',
            'email'    => 'anna@exemple.com',
            'password' => Hash::make('password123'),
        ]);

        $usuari2 = User::create([
            'name'     => 'Pere Gómez',
            'email'    => 'pere@exemple.com',
            'password' => Hash::make('password123'),
        ]);

        // Recuperem els serveis ja creats pel ServeiSeeder.
        // first() retorna el primer registre que coincideix amb la condició.
        $estudi      = Servei::where('nom', 'Estudi Biomecànic')->first();
        $ajust       = Servei::where('nom', 'Ajust de cales')->first();
        $fisioterapia = Servei::where('nom', 'Fisioteràpia')->first();

        // Creem 3 reserves de prova relacionant usuaris i serveis.
        // Reserva::create() insereix una fila a 'reserves' amb les claus foranes.

        Reserva::create([
            'user_id'   => $usuari1->id,
            'servei_id' => $estudi->id,
            'estat'     => 'Confirmada automàticament',
            'fitxer_adjunt' => null,
        ]);

        Reserva::create([
            'user_id'   => $usuari1->id,
            'servei_id' => $fisioterapia->id,
            'estat'     => 'Confirmada automàticament',
            'fitxer_adjunt' => null,
        ]);

        Reserva::create([
            'user_id'   => $usuari2->id,
            'servei_id' => $ajust->id,
            'estat'     => 'Pendent de revisió',
            'fitxer_adjunt' => null,
        ]);
    }
}
