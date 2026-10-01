<?php

function obtenirInfoServei(string $servei_id): array {
    $taula_serveis = [
        'estudi_complet' => [
            'nom_format' => 'Estudi Biomecànic Complet',
            'temps_estimat' => '2 hores',
            'recomanacions' => 'Portar bicicleta neta, culot i sabatilles.',
            'prioritat' => 'Alta'
        ],
        'ajust_cales' => [
            'nom_format' => 'Ajust de cales ràpid',
            'temps_estimat' => '30 minuts',
            'recomanacions' => 'Portar només les sabatilles de ciclisme.',
            'prioritat' => 'Baixa'
        ],
        'fisioterapia' => [
            'nom_format' => 'Sessió de Fisioteràpia',
            'temps_estimat' => '1 hora',
            'recomanacions' => 'Portar roba còmoda i tovallola.',
            'prioritat' => 'Normal'
        ]
    ];


    return $taula_serveis[$servei_id] ?? [
        'nom_format' => 'Servei Desconegut',
        'temps_estimat' => '-',
        'recomanacions' => 'Revisa la teua selecció',
        'prioritat' => 'Baixa'
    ];
}


function calcularEstatReserva(string $prioritat, string $nom_fitxer): string {

    if ($prioritat === 'Alta' && empty($nom_fitxer)) {
        return 'Pendent de revisió (Manca adjuntar documentació prèvia)';
    }
    
    return 'Confirmada automàticament';
}
?>