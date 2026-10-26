<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\ReglaEstatReserva;

class ReglaEstatReservaTest extends TestCase {
    
    public function testServeiAltaPrioritatSenseFitxerQuedaPendent(): void {
        $regla = new ReglaEstatReserva();
        $resultat = $regla->avaluar('Alta', '');
        $this->assertEquals('Pendent de revisió (Manca adjuntar documentació prèvia)', $resultat);
    }

    public function testServeiAltaPrioritatAmbFitxerQuedaConfirmat(): void {
        $regla = new ReglaEstatReserva();
        $resultat = $regla->avaluar('Alta', 'informe_metge.pdf');
        $this->assertEquals('Confirmada automàticament', $resultat);
    }

    public function testServeiNormalSempreQuedaConfirmat(): void {
        $regla = new ReglaEstatReserva();
        $resultat = $regla->avaluar('Normal', '');
        $this->assertEquals('Confirmada automàticament', $resultat);
    }
}