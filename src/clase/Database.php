<?php
namespace App\clase;

use PDO;
use PDOException;
use RuntimeException;

class Database {
    public static function connect(): PDO {
        $configPath = __DIR__ . '/../config/database.php';
        
        if (!file_exists($configPath)) {
            throw new RuntimeException("Falta el fitxer de configuració config/database.php");
        }

        $config = require $configPath;
        
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";
        $opcions = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        try {
            return new PDO($dsn, $config['user'], $config['pass'], $opcions);
        } catch (PDOException $e) {
            throw new RuntimeException("Error de connexió a la BBDD: " . $e->getMessage());
        }
    }
}