<?php

namespace App\Services;

// Els Serveis (Services) contenen la LÒGICA DE NEGOCI de l'aplicació.
// El controlador els crida, però no sap COM fan la feina per dins.
// Això es diu "separació de responsabilitats": cada classe fa una sola cosa.

class RecorregutService
{
    /**
     * Prepara les dades que s'enviaran a la vista.
     *
     * Rep un nom com a paràmetre i torna un array amb:
     *   - 'salutacio': un missatge de benvinguda personalitzat
     *   - 'hora_actual': l'hora del servidor en el moment de la petició
     *
     * now() és un helper de Laravel que torna l'hora actual com a objecte Carbon.
     * format('H:i:s') el converteix a text llegible (hores:minuts:segons).
     */
    public function prepararDades(string $nom): array
    {
        return [
            // Concatenem el nom rebut per personalitzar el missatge
            'salutacio'   => "Hola, {$nom}! Benvingut/da al recorregut de Laravel.",

            // now() és equivalent a Carbon::now(); retorna l'hora del servidor
            'hora_actual' => now()->format('H:i:s'),
        ];
    }
}
