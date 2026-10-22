<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Mètode no permés. Utilitza POST.']);
    exit;
}


$raw_input = file_get_contents('php://input');
$input = json_decode($raw_input, true);

if ($input === null || !is_array($input)) {
    http_response_code(400);
    echo json_encode(['error' => 'El format JSON del cos de la petició és invàlid o està buit.']);
    exit;
}

$email = $input['email'] ?? '';
$password = $input['password'] ?? '';

if (verificarLogin($email, $password)) {
    $token = bin2hex(random_bytes(16));
    
    $usuaris = obtenirUsuaris();
    $usuaris[$email]['api_token'] = $token;

    file_put_contents(BASE_PATH . '/usuaris.json', json_encode($usuaris, JSON_PRETTY_PRINT), LOCK_EX);

    http_response_code(200);
    echo json_encode([
        'missatge' => 'Login correcte',
        'token' => $token
    ]);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Credencials incorrectes']);
}
?>