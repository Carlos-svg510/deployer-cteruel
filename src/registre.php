<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/auth.php';

$error = '';
$exit = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($nom) || empty($email) || empty($password)) {
        $error = 'Tots els camps són obligatoris.';
    } else {
        $resultat = registrarUsuari($email, $password, $nom);
        if ($resultat !== '') {
            $error = $resultat;
        } else {
            $exit = 'Registre completat correctament. Ja pots iniciar sessió.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Registre - Biomecànica</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Centre de Biomecànica Ciclista</h1>
        <nav>
            <a href="index.php">Inici</a>
            <a href="serveis.php">Els nostres serveis</a>
            <a href="reserva.php">Reservar</a>
            <a href="login.php" style="margin-left:15px;">Accedir</a>
            <a href="registre.php" class="actiu">Registre</a>
        </nav>
    </header>
    <main>
        <div class="capcalera-form"><h2>Crear Compte</h2></div>
        <?php if ($error): ?><div class="alerta-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($exit): ?><div class="resum-reserva"><h3 style="color:#10b981;"><?= htmlspecialchars($exit) ?></h3><a href="login.php" class="btn-enviar" style="text-align:center; display:block; margin-top:15px; text-decoration:none;">Anar al Login</a></div><?php else: ?>
        <form method="POST" class="form-modern">
            <div class="form-grup"><label>Nom complet</label><input type="text" name="nom" required></div>
            <div class="form-grup"><label>Correu electrònic</label><input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;"></div>
            <div class="form-grup"><label>Contrasenya</label><input type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;"></div>
            <button type="submit" class="btn-enviar">Registrar-se</button>
        </form>
        <?php endif; ?>
    </main>
</body>
</html>