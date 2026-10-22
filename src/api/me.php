<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';

header('Content-Type: application/json; charset=utf-8');

$auth_header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';


if (empty($auth_header) && function_exists('apache_request_headers')) {
    $headers = apache_request_headers();
    $auth_header = $headers['Authorization'] ?? $headers['authorization'] ?? '';
}

if (!str_starts_with($auth_header, 'Bearer ')) {
    http_response_code(401);
    echo json_encode(['error' => 'Accés denegat. Falta el token Bearer.']);
    exit;
}

$token_rebut = substr($auth_header, 7);

$usuari_autenticat = buscarUsuariPerToken($token_rebut);

if ($usuari_autenticat) {
    http_response_code(200);
    echo json_encode([
        'email' => $usuari_autenticat['email'],
        'nom' => $usuari_autenticat['nom'],
        'rol' => 'ciclista'
    ]);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Token invàlid o caducat.']);
}
?>