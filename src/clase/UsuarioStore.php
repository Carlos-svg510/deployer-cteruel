<?php
namespace App\clase;

use RuntimeException;

class UsuarioStore
{
    private string $fitxer;

    public function __construct()
    {
        $this->fitxer = BASE_PATH . '/usuaris.json';
    }

    public function llegirTots(): array
    {
        if (!file_exists($this->fitxer)) {
            file_put_contents($this->fitxer, json_encode([]), LOCK_EX);
        }
        return json_decode(file_get_contents($this->fitxer), true) ?: [];
    }

    public function escriureTots(array $usuaris): void
    {
        $bytes = file_put_contents(
            $this->fitxer,
            json_encode($usuaris, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );

        if ($bytes === false) {
            throw new RuntimeException("No s'ha pogut escriure el fitxer d'usuaris.");
        }
    }

    public function trobarPerEmail(string $email): ?array
    {
        $usuaris = $this->llegirTots();
        return $usuaris[$email] ?? null;
    }

    public function actualitzarUsuari(string $email, array $dades): void
    {
        $usuaris = $this->llegirTots();
        $usuaris[$email] = $dades;
        $this->escriureTots($usuaris);
    }
}
