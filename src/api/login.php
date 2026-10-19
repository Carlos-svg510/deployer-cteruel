<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';


header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Mètode no permés. Utilitza POST.']);
    exit;
}


$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'] ?? '';
$password = $input['password'] ?? '';

if (verificarLogin($email, $password)) {

    $token = bin2hex(random_bytes(16));
    
    $usuaris = obtenirUsuaris();
    $usuaris[$email]['api_token'] = $token;
    file_put_contents(BASE_PATH . '/usuaris.json', json_encode($usuaris, JSON_PRETTY_PRINT));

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