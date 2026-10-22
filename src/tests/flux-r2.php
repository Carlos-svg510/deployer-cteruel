<?php
declare(strict_types=1);


$baseUrl = rtrim(getenv('BASE_URL') ?: 'http://localhost:8115/api', '/');
$demoUser = getenv('DEMO_USER') ?: 'demo@batoi.com';
$demoPassword = getenv('DEMO_PASSWORD') ?: '123456';


function comprova(bool $condicio, string $missatge): void {
    if (!$condicio) {
        fwrite(STDERR, "❌ ERROR: $missatge\n");
        exit(1);
    }
    echo "✅ OK: $missatge\n";
}


function peticioApi(string $url, ?array $dades_json = null, ?string $token = null): array {
    $curl = curl_init($url);
    $opcions = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => false,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json']
    ];

    if ($dades_json !== null) {
        $opcions[CURLOPT_POST] = true;
        $opcions[CURLOPT_POSTFIELDS] = json_encode($dades_json);
    }

    if ($token !== null) {
        $opcions[CURLOPT_HTTPHEADER][] = "Authorization: Bearer $token";
    }

    curl_setopt_array($curl, $opcions);
    $cos = curl_exec($curl);
    
    if ($cos === false) {
        throw new RuntimeException("Error cURL: " . curl_error($curl));
    }
    
    $codi = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    
    return [
        'codi' => $codi,
        'cos' => $cos,
        'dades' => json_decode($cos, true)
    ];
}

echo "=== INICIANT TESTS DE FLUX (R2M7) ===\n";


$res_sense_auth = peticioApi("$baseUrl/me.php");
comprova($res_sense_auth['codi'] === 401, 'L\'accés sense token retorna 401 Unauthorized.');


$res_login_mal = peticioApi("$baseUrl/login.php", ['email' => $demoUser, 'password' => 'falsa123']);
comprova($res_login_mal['codi'] === 401, 'El login amb password fals retorna 401.');


$res_login_bo = peticioApi("$baseUrl/login.php", ['email' => $demoUser, 'password' => $demoPassword]);
comprova($res_login_bo['codi'] === 200, 'El login correcte retorna 200 OK.');
comprova(isset($res_login_bo['dades']['token']), 'La resposta del login inclou un Token.');
$token_extret = $res_login_bo['dades']['token'];


$res_amb_auth = peticioApi("$baseUrl/me.php", null, $token_extret);
comprova($res_amb_auth['codi'] === 200, 'L\'accés amb Token vàlid retorna 200 OK.');
comprova($res_amb_auth['dades']['email'] === $demoUser, 'El perfil retornat coincideix amb l\'usuari.');


$res_token_invalid = peticioApi("$baseUrl/me.php", null, $token_extret . "_trencat");
comprova($res_token_invalid['codi'] === 401, 'Reutilitzar un token alterat o invalidat retorna 401.');

echo "\nTOTS ELS TESTS HAN PASSAT CORRECTAMENT!\n";
exit(0); 
?>