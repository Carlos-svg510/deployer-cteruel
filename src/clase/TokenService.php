<?php
namespace App\clase;

class TokenService
{
    public function __construct(private readonly UsuarioStore $store) {}

    public function generarIGuardar(string $email): string
    {
        $token = bin2hex(random_bytes(16));

        $usuari = $this->store->trobarPerEmail($email);
        if ($usuari === null) {
            throw new \RuntimeException("Usuari '{$email}' no trobat.");
        }

        $usuari['api_token'] = $token;
        $this->store->actualitzarUsuari($email, $usuari);

        return $token;
    }

    public function validar(string $token_rebut): ?array
    {
        $usuaris = $this->store->llegirTots();

        foreach ($usuaris as $email => $dades) {
            if (isset($dades['api_token']) && $dades['api_token'] === $token_rebut) {
                return [
                    'email' => $email,
                    'nom'   => $dades['nom'],
                ];
            }
        }

        return null;
    }
}
