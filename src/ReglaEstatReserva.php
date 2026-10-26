<?php
namespace App;

final class ReglaEstatReserva {
    public function avaluar(string $prioritat, string $nom_fitxer): string {
        if ($prioritat === 'Alta' && empty($nom_fitxer)) {
            return 'Pendent de revisió (Manca adjuntar documentació prèvia)';
        }
        return 'Confirmada automàticament';
    }
}