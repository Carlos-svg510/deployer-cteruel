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

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Format de correu invàlid.";
    }
    if (strlen($password) < 6) {
        return "La contrasenya ha de tindre almenys 6 caràcters.";
    }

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


function estaAutenticat(): bool {
    return isset($_SESSION['user_id']);
}
?>