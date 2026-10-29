<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/auth.php';


if (!estaAutenticat()) {
    http_response_code(403);
    require __DIR__ . '/403.php';
    exit;
}


$pdo = \App\Database::connect();
$stmt = $pdo->prepare('SELECT * FROM reserves WHERE usuari_email = :email ORDER BY data_registre DESC');
$stmt->execute(['email' => $_SESSION['user_id']]);
$reserves = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>El meu Historial</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Centre de Biomecànica Ciclista</h1>
        <nav>
            <a href="index.php">Inici</a>
            <a href="serveis.php">Els nostres serveis</a>
            <a href="reserva.php">Reservar</a>
            <a href="historial.php" class="actiu">El meu Historial</a>
            <span style="color:var(--accent); margin-left:15px; font-weight:bold;">👋 Hola, <?= htmlspecialchars($_SESSION['user_nom'] ?? '') ?></span>
            <a href="logout.php" style="color:#ef4444; border: 1px solid #ef4444;">Eixir</a>
        </nav>
    </header>
    <main>
        <div class="capcalera-form">
            <h2>Les meues Reserves (Base de Dades)</h2>
            <p>Dades persistides oficialment al sistema.</p>
        </div>

        <?php if (count($reserves) === 0): ?>
            <div class="alerta-error" style="background:#1e293b; color:#94a3b8; border-color:#334155;">Encara no tens cap reserva al teu nom.</div>
        <?php else: ?>
            <?php foreach ($reserves as $r): ?>
                <div class="ticket-detalls" style="background:rgba(11,17,32,0.5); border:1px solid #334155;">
                    <h3 style="margin-top:0; color:var(--accent);"><?= htmlspecialchars($r['servei']) ?></h3>
                    <p><strong>Ciclista:</strong> <?= htmlspecialchars($r['nom_ciclista']) ?></p>
                    <p><strong>Estat:</strong> <span class="badge"><?= htmlspecialchars($r['estat']) ?></span></p>
                    <p class="ticket-meta">Registrat: <?= htmlspecialchars($r['data_registre']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>