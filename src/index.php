<?php
require_once __DIR__ . '/bootstrap.php';


$serveis_valids = ['Estudi Biomecànic Complet', 'Ajust de cales ràpid', 'Sessió de Fisioteràpia'];
$cookie_bruta = $_COOKIE['preferencia_servei'] ?? null;
$servei_recomanat = in_array($cookie_bruta, $serveis_valids, true) ? $cookie_bruta : null;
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
            <?php if (isset($_SESSION['user_id'])): ?>
                <span style="color:var(--accent); margin-left:15px; font-weight:bold;">👋 Hola, <?= htmlspecialchars($_SESSION['user_nom'], ENT_QUOTES, 'UTF-8') ?></span>
                <a href="logout.php" style="color:#ef4444; border: 1px solid #ef4444;">Eixir</a>
            <?php else: ?>
                <a href="login.php" style="margin-left:15px;">Accedir</a>
                <a href="registre.php">Registre</a>
            <?php endif; ?>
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