<?php
namespace App\clase;

use PDOException;
use RuntimeException;

class ReservaRepository
{
    public function __construct(private readonly \PDO $pdo) {}

    public function guardar(array $dades): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO reserves (usuari_email, nom_ciclista, servei, estat, fitxer_adjunt)
             VALUES (:email, :nom, :servei, :estat, :fitxer)'
        );

        try {
            $stmt->execute([
                'email'  => $dades['email'],
                'nom'    => $dades['nom'],
                'servei' => $dades['servei'],
                'estat'  => $dades['estat'],
                'fitxer' => $dades['fitxer'],
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'No s\'ha pogut guardar la reserva a la base de dades: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    public function obtenirPerUsuari(string $email): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM reserves WHERE usuari_email = :email ORDER BY data_registre DESC'
        );
        $stmt->execute(['email' => $email]);
        return $stmt->fetchAll();
    }
}
