<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Una migració és com un "script SQL amb superpoderes".
// En lloc d'escriure SQL a mà, usem PHP per crear i esborrar taules.
// up()   → s'executa quan fem: php artisan migrate       (CREA la taula)
// down() → s'executa quan fem: php artisan migrate:rollback (ESBORRA la taula)

return new class extends Migration
{
    // Crea la taula 'serveis' a la base de dades
    public function up(): void
    {
        Schema::create('serveis', function (Blueprint $table) {
            // id() crea una columna 'id' autoincremental (clau primària)
            $table->id();

            // string() crea una columna de text curt (VARCHAR 255 per defecte)
            $table->string('nom');

            // 'durada' guarda text com "2 hores" o "30 minuts"
            $table->string('durada');

            // 'prioritat' indica si el servei és Alta, Normal o Baixa
            $table->string('prioritat');

            // text() permet textos llargs (descripcions, instruccions...)
            $table->text('recomanacions');

            // timestamps() afegeix created_at i updated_at automàticament
            $table->timestamps();
        });
    }

    // Esborra la taula 'serveis' si fem rollback
    public function down(): void
    {
        Schema::dropIfExists('serveis');
    }
};
