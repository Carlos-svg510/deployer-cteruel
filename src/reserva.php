<?php
$error = '';
$missatge_exit = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_ciclista = $_POST['nom'] ?? '';
    $tipus_servei = $_POST['servei'] ?? '';
    $accepta_condicions = $_POST['condicions'] ?? null;
    $serveis_permesos = ['estudi_complet', 'ajust_cales', 'fisioterapia'];

    if (empty(trim($nom_ciclista))) {
        $error = "El nom no pot estar buit.";
    } elseif (!in_array($tipus_servei, $serveis_permesos)) {
        $error = "El servei seleccionat no és vàlid.";
    } elseif ($accepta_condicions === null) {
        $error = "Has d'acceptar les condicions del centre per sol·licitar la reserva.";
    } else {
        $missatge_exit = "Petició inicial vàlida. Hem rebut la teua sol·licitud per a: " . htmlspecialchars($tipus_servei, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Sol·licitar Reserva - Biomecànica Ciclista</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-reserva {
            background: #fff;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            max-width: 400px;
        }
        .form-reserva label {
            display: block;
            font-weight: bold;
            margin: 15px 0 5px;
        }
        .form-reserva input[type="text"], 
        .form-reserva select {
            width: 100%;
            padding: 8px;
            border: 1px solid #aaa;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .check-grup {
            margin: 15px 0;
            background: #f4f4f4;
            padding: 10px;
            border-left: 4px solid #0f172a;
        }
        .btn-enviar {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            background-color: #0f172a;
            color: #ffcc00;
            font-weight: bold;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-enviar:hover {
            background-color: #1e293b;
        }
    </style>
</head>
<body>
    <header>
        <h1>Centre de Biomecànica Ciclista</h1>
        <nav>
            <a href="index.php">Inici</a>
            <a href="serveis.php">🛠️ Els nostres serveis</a>
            <a href="reserva.php" class="actiu">Reservar</a>
        </nav>
    </header>
    <main>
        <h2>Sol·licitud de servei</h2>

        <?php if ($error): ?>
            <div style="background: #ffcccc; color: #cc0000; padding: 10px; border-left: 5px solid #cc0000; margin-bottom: 15px;">
                <strong>Error:</strong> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php elseif ($missatge_exit): ?>
            <div style="background: #ccffcc; color: #006600; padding: 10px; border-left: 5px solid #006600; margin-bottom: 15px;">
                <?= $missatge_exit ?>
            </div>
        <?php endif; ?>

        <form action="reserva.php" method="POST" class="form-reserva">
            <label for="nom">👤 Nom i cognoms:</label>
            <input type="text" id="nom" name="nom" placeholder="Ex: Alejandro Valverde">
            
            <label for="servei">Quin servei necessites?</label>
            <select id="servei" name="servei">
                <option value="">-- Selecciona una opció --</option>
                <option value="estudi_complet">Estudi Biomecànic Complet</option>
                <option value="ajust_cales">Ajust de cales ràpid</option>
                <option value="fisioterapia">Sessió de Fisioteràpia</option>
            </select>
            
            <div class="check-grup">
                <label style="font-weight: normal; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" id="condicions" name="condicions" value="acceptat">
                    He llegit i accepte les condicions de cancel·lació.
                </label>
            </div>
            
            <button type="submit" class="btn-enviar">Enviar Sol·licitud</button>
        </form>
    </main>
</body>
</html>