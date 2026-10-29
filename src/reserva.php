<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/auth.php';


if (!estaAutenticat()) {
    http_response_code(403);
    require __DIR__ . '/403.php';
    exit;
}

$error = '';
$reserva_guardada = null;


if (isset($_POST['netejar_esborrany'])) {
    unset($_SESSION['esborrany_reserva']);
    header("Location: reserva.php");
    exit;
}


$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$dispositiu = (strpos(strtolower($user_agent), 'mobi') !== false) ? 'Mòbil' : 'Escriptori';


$nom_ciclista = $_POST['nom'] ?? $_SESSION['esborrany_reserva']['nom'] ?? '';
$tipus_servei = $_POST['servei'] ?? $_SESSION['esborrany_reserva']['servei'] ?? '';
$accepta_condicions = $_POST['condicions'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['netejar_esborrany'])) {


    $_SESSION['esborrany_reserva'] = [
        'nom' => $nom_ciclista,
        'servei' => $tipus_servei
    ];

    $serveis_permesos = ['estudi_complet', 'ajust_cales', 'fisioterapia'];

    if (empty(trim($nom_ciclista))) {
        $error = "El nom no pot estar buit.";
    } elseif (!in_array($tipus_servei, $serveis_permesos, true)) {
        $error = "El servei seleccionat no és vàlid.";
    } elseif ($accepta_condicions !== 'acceptat') {
        $error = "Has d'acceptar les condicions del centre.";
    } else {

        $resultat_fitxer = processarFitxerAdjunt($_FILES['justificant'] ?? null);

        if (!empty($resultat_fitxer['error'])) {
            $error = $resultat_fitxer['error'];
        } else {
            $nom_arxiu_pujat = $resultat_fitxer['nom_fitxer'];
            
            $info_servei = obtenirInfoServei($tipus_servei);
            
            $reglaEstat = new \App\ReglaEstatReserva();
            $estat_calculat = $reglaEstat->avaluar($info_servei['prioritat'], $nom_arxiu_pujat);


            $pdo = \App\Database::connect();
            $stmt = $pdo->prepare(
                'INSERT INTO reserves (usuari_email, nom_ciclista, servei, estat, fitxer_adjunt) 
                 VALUES (:email, :nom, :servei, :estat, :fitxer)'
            );
            $stmt->execute([
                'email'  => $_SESSION['user_id'],
                'nom'    => $nom_ciclista,
                'servei' => $info_servei['nom_format'],
                'estat'  => $estat_calculat,
                'fitxer' => $nom_arxiu_pujat ?: 'Cap'
            ]);

            $reserva_guardada = [
                'nom' => $nom_ciclista,
                'servei_detall' => $info_servei['nom_format'],
                'durada' => $info_servei['temps_estimat'],
                'recomanacions' => $info_servei['recomanacions'],
                'estat' => $estat_calculat,
                'fitxer_adjunt' => $nom_arxiu_pujat ?: 'Sense adjunt',
                'data_registre' => date('d/m/Y H:i:s')
            ];

            unset($_SESSION['esborrany_reserva']);


            setcookie('preferencia_servei', $info_servei['nom_format'], time() + (86400 * 30), '/');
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
            <a href="serveis.php">Els nostres serveis</a>
            <a href="reserva.php" class="actiu">Reservar</a>
            <a href="historial.php">El meu Historial</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span style="color:var(--accent); margin-left:15px; font-weight:bold;">Hola,
                    <?= htmlspecialchars($_SESSION['user_nom'], ENT_QUOTES, 'UTF-8') ?></span>
                <a href="logout.php" style="color:#ef4444; border: 1px solid #ef4444;">Eixir</a>
            <?php else: ?>
                <a href="login.php" style="margin-left:15px;">Accedir</a>
                <a href="registre.php">Registre</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <div class="capcalera-form">
            <h2>Sol·licitud de servei</h2>
            <p>Processant petició des d'un dispositiu de tipus: <strong><?= $dispositiu ?></strong></p>
        </div>


        <?php if (isset($_SESSION['esborrany_reserva']) && !$reserva_guardada && !$error): ?>
            <div class="alerta"
                style="background-color: rgba(16, 185, 129, 0.1); border-left: 5px solid var(--accent); padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                <span style="color: var(--accent);">📝 Hem recuperat el teu esborrany de sessió anterior.</span>
                <form method="POST" style="display:inline; margin-left: 10px;">
                    <button type="submit" name="netejar_esborrany"
                        style="background:none; border:none; color:var(--text-main); font-weight:bold; cursor:pointer; text-decoration:underline;">Netejar
                        formulari</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alerta-error">
                <strong>Error:</strong> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($reserva_guardada): ?>
            <div class="resum-reserva">
                <h3>✅ Ticket de Reserva</h3>
                <div class="ticket-detalls">
                    <p><strong>Nom:</strong> <?= htmlspecialchars($reserva_guardada['nom'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Servei:</strong>
                        <?= htmlspecialchars($reserva_guardada['servei_detall'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Estat:</strong> <span
                            class="badge"><?= htmlspecialchars($reserva_guardada['estat'], ENT_QUOTES, 'UTF-8') ?></span>
                    </p>
                    <hr style="border: 0; border-top: 1px dashed #334155; margin: 15px 0;">
                    <p class="ticket-meta">Registrat el <?= $reserva_guardada['data_registre'] ?></p>
                </div>
                <a href="reserva.php" class="btn-secundari">Nova reserva</a>
            </div>
        <?php else: ?>
            <form action="reserva.php" method="POST" enctype="multipart/form-data" class="form-modern">
                <div class="form-grup">
                    <input type="text" id="nom" name="nom" placeholder=" "
                        value="<?= htmlspecialchars($nom_ciclista, ENT_QUOTES, 'UTF-8') ?>">
                    <label for="nom" class="flotant">👤 Nom i cognoms</label>
                </div>

                <div class="form-grup">
                    <select id="servei" name="servei">
                        <option value="">-- Selecciona un servei --</option>
                        <option value="estudi_complet" <?= $tipus_servei === 'estudi_complet' ? 'selected' : '' ?>>Estudi
                            Biomecànic Complet</option>
                        <option value="ajust_cales" <?= $tipus_servei === 'ajust_cales' ? 'selected' : '' ?>>Ajust de cales
                            ràpid</option>
                        <option value="fisioterapia" <?= $tipus_servei === 'fisioterapia' ? 'selected' : '' ?>>Sessió de
                            Fisioteràpia</option>
                    </select>
                </div>

                <div class="form-grup pujada-fitxer">
                    <label for="justificant">📎 Adjuntar informe (Opcional)</label>
                    <input type="file" id="justificant" name="justificant" accept=".jpg,.jpeg,.png,.pdf">
                </div>

                <div class="check-grup">
                    <label class="checkbox-container">
                        <input type="checkbox" id="condicions" name="condicions" value="acceptat"
                            <?= $accepta_condicions === 'acceptat' ? 'checked' : '' ?>>
                        Accepte les condicions de cancel·lació.
                    </label>
                </div>

                <button type="submit" class="btn-enviar">Confirmar Sol·licitud</button>
            </form>
        <?php endif; ?>
    </main>
</body>

</html>