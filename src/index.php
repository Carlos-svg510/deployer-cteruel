<?php
require_once __DIR__ . '/bootstrap.php';
$servei_recomanat = $_COOKIE['preferencia_servei'] ?? null;
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Centre de Biomecànica Ciclista</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Centre de Biomecànica Ciclista</h1>
        <nav>
            <a href="index.php" class="actiu">Inici</a>
            <a href="serveis.php">Els nostres serveis</a>
            <a href="reserva.php">Reservar</a>
        </nav>
    </header>
    <main>
        <div class="capcalera-form" style="text-align:center;">
            <h2>Optimitza el teu rendiment</h2>
            <p>Benvingut al nostre sistema de reserves per a estudis biomecànics i fisioteràpia.</p>
        </div>
        
        <?php if ($servei_recomanat): ?>
            <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--accent); padding: 20px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
                <p style="color: var(--accent); font-weight: bold; margin: 0;">🚲 Últim servei visitat: <?= htmlspecialchars($servei_recomanat, ENT_QUOTES, 'UTF-8') ?></p>
                <a href="reserva.php" class="btn-secundari" style="margin-top: 15px;">Repetir reserva</a>
            </div>
        <?php endif; ?>

        <div class="backend-check" style="text-align:center;">
            <p><strong>Dada del servidor:</strong> Hora generada a les <?php echo date('H:i:s'); ?></p>
        </div>
    </main>
</body>
</html>