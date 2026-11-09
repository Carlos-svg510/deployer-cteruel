<?php
require_once __DIR__ . '/bootstrap.php';

function obtenirUsuaris(): array {
    $store = new \App\clase\UsuarioStore();
    return $store->llegirTots();
}

function registrarUsuari(string $email, string $password, string $nom): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Format de correu invàlid.";
    }
    if (strlen($password) < 6) {
        return "La contrasenya ha de tindre almenys 6 caràcters.";
    }

    $store   = new \App\clase\UsuarioStore();
    $usuaris = $store->llegirTots();

    if (isset($usuaris[$email])) {
        return "Este correu ja està registrat.";
    }

    $store->actualitzarUsuari($email, [
        'nom'  => $nom,
        'hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    return "";
}

function verificarLogin(string $email, string $password): bool {
    $store  = new \App\clase\UsuarioStore();
    $usuari = $store->trobarPerEmail($email);

    if ($usuari !== null && password_verify($password, $usuari['hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $email;
        $_SESSION['user_nom'] = $usuari['nom'];
        return true;
    }
    return false;
}

function estaAutenticat(): bool {
    return isset($_SESSION['user_id']);
}

function buscarUsuariPerToken(string $token_rebut): ?array {
    $tokenService = new \App\clase\TokenService(new \App\clase\UsuarioStore());
    return $tokenService->validar($token_rebut);
}
