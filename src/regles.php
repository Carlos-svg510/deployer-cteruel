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
function processarFitxerAdjunt(?array $arxiu): array {
    $resultat = ['error' => '', 'nom_fitxer' => ''];
    
    if (!$arxiu || $arxiu['error'] === UPLOAD_ERR_NO_FILE) {
        return $resultat;
    }

    $mida_maxima = 2 * 1024 * 1024;
    $extensions_permeses = ['jpg', 'jpeg', 'png', 'pdf'];
    $extensio = strtolower(pathinfo($arxiu['name'], PATHINFO_EXTENSION));

    if ($arxiu['size'] > $mida_maxima) {
        $resultat['error'] = "El fitxer és massa gran. El límit és 2MB.";
        return $resultat;
    }

    if (!in_array($extensio, $extensions_permeses, true)) {
        $resultat['error'] = "Format no permés. Només s'accepten imatges (JPG, PNG) o documents PDF.";
        return $resultat;
    }

    if ($arxiu['error'] === UPLOAD_ERR_OK) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_real = finfo_file($finfo, $arxiu['tmp_name']);
        $mimes_permesos = ['image/jpeg', 'image/png', 'application/pdf'];
        
        if (!in_array($mime_real, $mimes_permesos, true)) {
            $resultat['error'] = "El contingut del fitxer no es correspon amb un format vàlid.";
            return $resultat;
        }
        
        $directori_pujades = BASE_PATH . '/uploads';
        if (!is_dir($directori_pujades) && !@mkdir($directori_pujades, 0777, true)) {
            $resultat['error'] = "Error de permisos al servidor.";
            return $resultat;
        }
        
        $nom_arxiu_pujat = bin2hex(random_bytes(8)) . '.' . $extensio;
        if (!@move_uploaded_file($arxiu['tmp_name'], $directori_pujades . '/' . $nom_arxiu_pujat)) {
            $resultat['error'] = "Error de permisos: No s'ha pogut guardar el fitxer.";
        } else {
            $resultat['nom_fitxer'] = $nom_arxiu_pujat;
        }
    } else {
        $resultat['error'] = "S'ha produït un error en pujar el fitxer.";
    }

    return $resultat;
}
?>