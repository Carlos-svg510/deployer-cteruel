<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (verificarLogin($email, $password)) {
        header('Location: reserva.php');
        exit;
    } else {
        $error = 'Credencials incorrectes o usuari no trobat.';
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Login - Biomecànica</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Centre de Biomecànica Ciclista</h1>
        <nav>
            <a href="index.php">Inici</a>
            <a href="serveis.php">Els nostres serveis</a>
            <a href="reserva.php">Reservar</a>
            <a href="login.php" class="actiu" style="margin-left:15px;">Accedir</a>
            <a href="registre.php">Registre</a>
        </nav>
    </header>
    <main>
        <div class="capcalera-form"><h2>Iniciar Sessió</h2><p>Accedix per gestionar les teues reserves.</p></div>
        <?php if ($error): ?><div class="alerta-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" class="form-modern">
            <div class="form-grup"><label>Correu electrònic</label><input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;"></div>
            <div class="form-grup"><label>Contrasenya</label><input type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;"></div>
            <button type="submit" class="btn-enviar">Entrar</button>
        </form>
    </main>
</body>
</html>