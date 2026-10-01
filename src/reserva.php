<?php
date_default_timezone_set('Europe/Madrid');

$error = '';
$reserva_guardada = null;

$nom_ciclista = $_POST['nom'] ?? '';
$tipus_servei = $_POST['servei'] ?? '';
$accepta_condicions = $_POST['condicions'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serveis_permesos = ['estudi_complet', 'ajust_cales', 'fisioterapia'];
    $arxiu = $_FILES['justificant'] ?? null;
    $nom_arxiu_pujat = '';

    if (empty(trim($nom_ciclista))) {
        $error = "El nom no pot estar buit.";
    } elseif (!in_array($tipus_servei, $serveis_permesos, true)) {
        $error = "El servei seleccionat no és vàlid.";
    } elseif ($accepta_condicions !== 'acceptat') {
        $error = "Has d'acceptar les condicions del centre per sol·licitar la reserva.";
    } else {
        if ($arxiu && $arxiu['error'] !== UPLOAD_ERR_NO_FILE) {
            $mida_maxima = 2 * 1024 * 1024;
            $extensions_permeses = ['jpg', 'jpeg', 'png', 'pdf'];
            $extensio = strtolower(pathinfo($arxiu['name'], PATHINFO_EXTENSION));

            if ($arxiu['size'] > $mida_maxima) {
                $error = "El fitxer és massa gran. El límit és 2MB.";
            } elseif (!in_array($extensio, $extensions_permeses, true)) {
                $error = "Format no permés. Només s'accepten imatges (JPG, PNG) o documents PDF.";
            } elseif ($arxiu['error'] === UPLOAD_ERR_OK) {
                
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime_real = finfo_file($finfo, $arxiu['tmp_name']);
                
                
                $mimes_permesos = ['image/jpeg', 'image/png', 'application/pdf'];
                
                if (!in_array($mime_real, $mimes_permesos, true)) {
                    $error = "El contingut del fitxer no es correspon amb una imatge o PDF vàlid.";
                } else {
                    $directori_pujades = __DIR__ . '/uploads';
                    if (!is_dir($directori_pujades) && !@mkdir($directori_pujades, 0777, true)) {
                        $error = "Error de permisos: El servidor no pot crear la carpeta d'arxius.";
                    } else {
                        
                        $nom_arxiu_pujat = bin2hex(random_bytes(8)) . '.' . $extensio;
                        
                        if (!@move_uploaded_file($arxiu['tmp_name'], $directori_pujades . '/' . $nom_arxiu_pujat)) {
                            $error = "Error de permisos: No s'ha pogut guardar el fitxer al servidor.";
                        }
                    }
                }
            } else {
                $error = "S'ha produït un error en pujar el fitxer.";
            }

        if (!$error) {
            $reserva_guardada = [
                'nom' => $nom_ciclista,
                'servei' => $tipus_servei,
                'fitxer_adjunt' => $nom_arxiu_pujat ?: 'Sense fitxer adjunt',
                'data_registre' => date('d/m/Y H:i:s')
            ];
        }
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
        .form-reserva { background: #fff; padding: 20px; border: 1px solid #ccc; border-radius: 6px; max-width: 400px; }
        .form-reserva label { display: block; font-weight: bold; margin: 15px 0 5px; }
        .form-reserva input[type="text"], .form-reserva select, .form-reserva input[type="file"] { width: 100%; padding: 8px; border: 1px solid #aaa; border-radius: 4px; box-sizing: border-box; }
        .check-grup { margin: 15px 0; background: #f4f4f4; padding: 10px; border-left: 4px solid #0f172a; }
        .btn-enviar { width: 100%; padding: 10px; margin-top: 10px; background-color: #0f172a; color: #ffcc00; font-weight: bold; border: none; border-radius: 4px; cursor: pointer; }
        .btn-enviar:hover { background-color: #1e293b; }
        .resum-reserva { background: #eff6ff; border-left: 5px solid #3b82f6; padding: 20px; border-radius: 8px; }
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
        <?php endif; ?>

        <?php if ($reserva_guardada): ?>
            <div class="resum-reserva">
                <h3>✅ Reserva Confirmada</h3>
                <p>La teua sol·licitud s'ha processat correctament amb les següents dades:</p>
                <ul>
                    <li><strong>Nom:</strong> <?= htmlspecialchars($reserva_guardada['nom'], ENT_QUOTES, 'UTF-8') ?></li>
                    <li><strong>Servei:</strong> <?= htmlspecialchars($reserva_guardada['servei'], ENT_QUOTES, 'UTF-8') ?></li>
                    <li><strong>Fitxer adjunt:</strong> <?= htmlspecialchars($reserva_guardada['fitxer_adjunt'], ENT_QUOTES, 'UTF-8') ?></li>
                    <li><strong>Data de sol·licitud:</strong> <?= $reserva_guardada['data_registre'] ?></li>
                </ul>
                <a href="reserva.php" style="display:inline-block; margin-top: 15px; color: #3b82f6; font-weight:bold;">fer una altra reserva</a>
            </div>
        <?php else: ?>
            <form action="reserva.php" method="POST" enctype="multipart/form-data" class="form-reserva">
                <label for="nom">👤 Nom i cognoms:</label>
                <input type="text" id="nom" name="nom" placeholder="Ex: Alejandro Valverde" value="<?= htmlspecialchars($nom_ciclista, ENT_QUOTES, 'UTF-8') ?>">
                
                <label for="servei">Quin servei necessites?</label>
                <select id="servei" name="servei">
                    <option value="">-- Selecciona una opció --</option>
                    <option value="estudi_complet" <?= $tipus_servei === 'estudi_complet' ? 'selected' : '' ?>>Estudi Biomecànic Complet</option>
                    <option value="ajust_cales" <?= $tipus_servei === 'ajust_cales' ? 'selected' : '' ?>>Ajust de cales ràpid</option>
                    <option value="fisioterapia" <?= $tipus_servei === 'fisioterapia' ? 'selected' : '' ?>>Sessió de Fisioteràpia</option>
                </select>

                <label for="justificant">📎 Adjuntar informe mèdic o foto de la bici (Opcional) los formatos admitidos son: .jpg, .jpeg, .png, .pdf</label>
                <input type="file" id="justificant" name="justificant" accept=".jpg,.jpeg,.png,.pdf">
                
                <div class="check-grup">
                    <label style="font-weight: normal; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox" id="condicions" name="condicions" value="acceptat" <?= $accepta_condicions === 'acceptat' ? 'checked' : '' ?>>
                        He llegit i accepte les condicions.
                    </label>
                </div>
                
                <button type="submit" class="btn-enviar">Processar Sol·licitud</button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>