CREATE DATABASE IF NOT EXISTS biomecanica;
USE biomecanica;

CREATE TABLE IF NOT EXISTS reserves (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuari_email VARCHAR(255) NOT NULL,
    nom_ciclista VARCHAR(255) NOT NULL,
    servei VARCHAR(100) NOT NULL,
    estat VARCHAR(100) NOT NULL,
    fitxer_adjunt VARCHAR(255),
    data_registre DATETIME DEFAULT CURRENT_TIMESTAMP
);