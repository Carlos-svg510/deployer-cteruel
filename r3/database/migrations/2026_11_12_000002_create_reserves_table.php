<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Aquesta migració crea la taula 'reserves'.
// IMPORTANT: ha d'executar-se DESPRÉS de 'serveis' i 'users' perquè
// les claus foranes (foreignId) apunten a eixes taules.
// L'ordre el controla el prefix numèric del nom del fitxer.

return new class extends Migration
{
    // Crea la taula 'reserves'
    public function up(): void
    {
        Schema::create('reserves', function (Blueprint $table) {
            $table->id();

            // foreignId() crea una columna 'user_id' (integer sense signe)
            // constrained() afegeix automàticament la FOREIGN KEY → users.id
            // onDelete('cascade') significa: si s'esborra l'usuari, s'esborren les seues reserves
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // foreignId per a serveis: cada reserva pertany a un servei concret
            $table->foreignId('servei_id')->constrained('serveis')->onDelete('cascade');

            // 'estat' guarda valors com "Confirmada", "Pendent de revisió", etc.
            $table->string('estat');

            // nullable() permet que el camp estiga buit (l'adjunt és opcional)
            $table->string('fitxer_adjunt')->nullable();

            $table->timestamps();
        });
    }

    // Esborra la taula 'reserves' si fem rollback
    public function down(): void
    {
        Schema::dropIfExists('reserves');
    }
};
