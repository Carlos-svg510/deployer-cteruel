<?php
require_once __DIR__ . '/bootstrap.php';

function obtenirUsuaris(): array {
    $fitxer = BASE_PATH . '/usuaris.json';
    if (!file_exists($fitxer)) {
        file_put_contents($fitxer, json_encode([]));
    }
    return json_decode(file_get_contents($fitxer), true) ?: [];
}

function registrarUsuari(string $email, string $password, string $nom): string {
    $usuaris = obtenirUsuaris();
    if (isset($usuaris[$email])) {
        return "Este correu ja està registrat.";
    }
    
    $usuaris[$email] = [
        'nom' => $nom,
        'hash' => password_hash($password, PASSWORD_DEFAULT)
    ];
    file_put_contents(BASE_PATH . '/usuaris.json', json_encode($usuaris, JSON_PRETTY_PRINT));
    return "";
}

function verificarLogin(string $email, string $password): bool {
    $usuaris = obtenirUsuaris();
    if (isset($usuaris[$email])) {

        if (password_verify($password, $usuaris[$email]['hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $email;
            $_SESSION['user_nom'] = $usuaris[$email]['nom'];
            return true;
        }
    }
    return false;
}


function requereixLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(403);
        exit('
        <div style="text-align:center; margin-top:100px; font-family:sans-serif; color:#f8fafc; background:#0b1120; height:100vh; padding:50px;">
            <h1 style="color:#ef4444; font-size:3rem;">🛑 Accés Denegat (403)</h1>
            <p style="font-size:1.2rem;">Has d\'iniciar sessió per poder realitzar reserves.</p>
            <a href="login.php" style="display:inline-block; background:#10b981; color:#fff; padding:15px 30px; text-decoration:none; border-radius:8px; font-weight:bold; margin-top:20px;">Anar al Login</a>
        </div>
        ');
    }
}
?>