<?php
namespace App\clase;

final class CatalegServeis
{
    private const SERVEIS = [
        'estudi_complet' => [
            'nom_format'    => 'Estudi Biomecànic Complet',
            'temps_estimat' => '2 hores',
            'recomanacions' => 'Portar bicicleta neta, culot i sabatilles.',
            'prioritat'     => 'Alta',
        ],
        'ajust_cales' => [
            'nom_format'    => 'Ajust de cales ràpid',
            'temps_estimat' => '30 minuts',
            'recomanacions' => 'Portar només les sabatilles de ciclisme.',
            'prioritat'     => 'Baixa',
        ],
        'fisioterapia' => [
            'nom_format'    => 'Sessió de Fisioteràpia',
            'temps_estimat' => '1 hora',
            'recomanacions' => 'Portar roba còmoda i tovallola.',
            'prioritat'     => 'Normal',
        ],
    ];

    public function obtenirInfoServei(string $servei_id): array
    {
        return self::SERVEIS[$servei_id] ?? [
            'nom_format'    => 'Servei Desconegut',
            'temps_estimat' => '-',
            'recomanacions' => 'Revisa la teua selecció',
            'prioritat'     => 'Baixa',
        ];
    }

    public function obtenirIdentificadors(): array
    {
        return array_keys(self::SERVEIS);
    }

    public function obtenirNomsFormals(): array
    {
        return array_column(self::SERVEIS, 'nom_format');
    }
}
