<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';

header('Content-Type: application/json; charset=utf-8');


$auth_header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

if (!str_starts_with($auth_header, 'Bearer ')) {
    http_response_code(401);
    echo json_encode(['error' => 'Accés denegat. Falta el token Bearer.']);
    exit;
}

$token_rebut = substr($auth_header, 7);
$usuaris = obtenirUsuaris();
$usuari_autenticat = null;
$email_usuari = null;


foreach ($usuaris as $email => $dades) {
    if (isset($dades['api_token']) && $dades['api_token'] === $token_rebut) {
        $usuari_autenticat = $dades;
        $email_usuari = $email;
        break;
    }
}

if ($usuari_autenticat) {
    http_response_code(200);
    echo json_encode([
        'email' => $email_usuari,
        'nom' => $usuari_autenticat['nom'],
        'rol' => 'ciclista'
    ]);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Token invàlid o caducat.']);
}
?>