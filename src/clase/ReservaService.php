<?php
namespace App\clase;

use App\ReglaEstatReserva;
use RuntimeException;

class ReservaService
{
    public function __construct(
        private readonly CatalegServeis    $cataleg,
        private readonly ReservaRepository $repository,
        private readonly ReglaEstatReserva $reglaEstat,
    ) {}

    public function processar(array $postDades, ?array $arxiu): array
    {
        $nom_ciclista       = $postDades['nom']       ?? '';
        $tipus_servei       = $postDades['servei']    ?? '';
        $accepta_condicions = $postDades['condicions'] ?? null;

        if (empty(trim($nom_ciclista))) {
            throw new \InvalidArgumentException("El nom no pot estar buit.");
        }
        if (!in_array($tipus_servei, $this->cataleg->obtenirIdentificadors(), true)) {
            throw new \InvalidArgumentException("El servei seleccionat no és vàlid.");
        }
        if ($accepta_condicions !== 'acceptat') {
            throw new \InvalidArgumentException("Has d'acceptar les condicions del centre.");
        }

        $resultat_fitxer = processarFitxerAdjunt($arxiu);
        if (!empty($resultat_fitxer['error'])) {
            throw new RuntimeException($resultat_fitxer['error']);
        }
        $nom_arxiu_pujat = $resultat_fitxer['nom_fitxer'];

        $info_servei    = $this->cataleg->obtenirInfoServei($tipus_servei);
        $estat_calculat = $this->reglaEstat->avaluar($info_servei['prioritat'], $nom_arxiu_pujat);

        try {
            $this->repository->guardar([
                'email'  => $postDades['email'],
                'nom'    => $nom_ciclista,
                'servei' => $info_servei['nom_format'],
                'estat'  => $estat_calculat,
                'fitxer' => $nom_arxiu_pujat ?: 'Cap',
            ]);
        } catch (RuntimeException $e) {
            if (!empty($nom_arxiu_pujat)) {
                $ruta_fitxer = BASE_PATH . '/uploads/' . $nom_arxiu_pujat;
                if (file_exists($ruta_fitxer)) {
                    @unlink($ruta_fitxer);
                }
            }
            throw $e;
        }

        return [
            'nom'           => $nom_ciclista,
            'servei_detall' => $info_servei['nom_format'],
            'durada'        => $info_servei['temps_estimat'],
            'recomanacions' => $info_servei['recomanacions'],
            'estat'         => $estat_calculat,
            'fitxer_adjunt' => $nom_arxiu_pujat ?: 'Sense adjunt',
            'data_registre' => date('d/m/Y H:i:s'),
        ];
    }
}
