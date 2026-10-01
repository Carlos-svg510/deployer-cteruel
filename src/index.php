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
        <div class="capcalera-form" style="text-align: center; padding: 20px 0;">
            <h2 style="font-size: 2.2rem; color: var(--accent);">Rendiment. Confort. Prevenció.</h2>
            <p style="font-size: 1.1rem; max-width: 500px; margin: 0 auto 30px;">Porta el teu ciclisme al següent nivell. Agenda el teu estudi biomecànic o sessió de fisioteràpia esportiva amb els millors especialistes.</p>
            
            <a href="reserva.php" class="btn-enviar" style="display: inline-block; width: auto; padding: 15px 40px; text-decoration: none;">Reservar ara</a>
        </div>

        <div class="backend-check" style="background: rgba(16, 185, 129, 0.05); border-left: 5px solid var(--accent); color: var(--text-muted); border-radius: 8px;">
            <p><strong>Status del Sistema:</strong> Backend operatiu. Pàgina generada per PHP a les <?php echo date('H:i:s'); ?>.</p>
        </div>
    </main>
</body>
</html>