<?php
date_default_timezone_set('Europe/Madrid');
require_once __DIR__ . '/regles.php';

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
                            $error = "Error de permisos: No s'ha pogut guardar el fitxer.";
                        }
                    }
                }
            } else {
                $error = "S'ha produït un error en pujar el fitxer.";
            }
        }

        if (!$error) {
            $info_servei = obtenirInfoServei($tipus_servei);
            $estat_calculat = calcularEstatReserva($info_servei['prioritat'], $nom_arxiu_pujat);

            $reserva_guardada = [
                'nom' => $nom_ciclista,
                'servei_detall' => $info_servei['nom_format'],
                'durada' => $info_servei['temps_estimat'],
                'recomanacions' => $info_servei['recomanacions'],
                'estat' => $estat_calculat,
                'fitxer_adjunt' => $nom_arxiu_pujat ?: 'Sense adjunt',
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
        <div class="capcalera-form">
            <h2>Sol·licitud de servei</h2>
            <p>Ompli les dades per iniciar el procés de reserva.</p>
        </div>

        <?php if ($error): ?>
            <div class="alerta-error">
                <strong>Error:</strong> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($reserva_guardada): ?>
            <div class="resum-reserva">
                <h3>✅ Ticket de Reserva</h3>
                <div class="ticket-detalls">
                    <p><strong>Nom de l'esportista:</strong> <?= htmlspecialchars($reserva_guardada['nom'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Servei Sol·licitat:</strong> <?= htmlspecialchars($reserva_guardada['servei_detall'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Durada estimada:</strong> <?= htmlspecialchars($reserva_guardada['durada'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Estat de la reserva:</strong> <span class="badge"><?= htmlspecialchars($reserva_guardada['estat'], ENT_QUOTES, 'UTF-8') ?></span></p>
                    <p><strong>Important:</strong> <?= htmlspecialchars($reserva_guardada['recomanacions'], ENT_QUOTES, 'UTF-8') ?></p>
                    <hr>
                    <p class="ticket-meta">Sol·licitat el <?= $reserva_guardada['data_registre'] ?> | Fitxer: <?= htmlspecialchars($reserva_guardada['fitxer_adjunt'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <a href="reserva.php" class="btn-secundari">Fer una altra reserva</a>
            </div>
        <?php else: ?>
            <form action="reserva.php" method="POST" enctype="multipart/form-data" class="form-modern">
                <div class="form-grup">
                    <input type="text" id="nom" name="nom" placeholder=" " value="<?= htmlspecialchars($nom_ciclista, ENT_QUOTES, 'UTF-8') ?>">
                    <label for="nom" class="flotant">👤 Nom i cognoms de l'esportista</label>
                </div>
                
                <div class="form-grup">
                    <select id="servei" name="servei">
                        <option value="">-- Selecciona una opció --</option>
                        <option value="estudi_complet" <?= $tipus_servei === 'estudi_complet' ? 'selected' : '' ?>>Estudi Biomecànic Complet</option>
                        <option value="ajust_cales" <?= $tipus_servei === 'ajust_cales' ? 'selected' : '' ?>>Ajust de cales ràpid</option>
                        <option value="fisioterapia" <?= $tipus_servei === 'fisioterapia' ? 'selected' : '' ?>>Sessió de Fisioteràpia</option>
                    </select>
                </div>

                <div class="form-grup pujada-fitxer">
                    <label for="justificant">📎 Adjuntar informe mèdic o foto (Opcional)</label>
                    <input type="file" id="justificant" name="justificant" accept=".jpg,.jpeg,.png,.pdf">
                    <span class="ajuda-text">Formats admesos: JPG, PNG, PDF (Màx 2MB)</span>
                </div>
                
                <div class="check-grup">
                    <label class="checkbox-container">
                        <input type="checkbox" id="condicions" name="condicions" value="acceptat" <?= $accepta_condicions === 'acceptat' ? 'checked' : '' ?>>
                        He llegit i accepte les condicions de cancel·lació.
                    </label>
                </div>
                
                <button type="submit" class="btn-enviar">Confirmar Sol·licitud</button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>