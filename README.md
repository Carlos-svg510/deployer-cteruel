# Centre de Biomecànica Ciclista — R2M9

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R2M9 — Persistència mínima amb BBDD |
| Què he fet | He establert persistència real de dades connectant el projecte a **MySQL** mitjançant **PDO**. He creat l'esquema de la taula (`schema.sql`), he separat la configuració de connexió per ocultar els secrets de Git, i he implementat una operació d'Alta (INSERT) i una Lectura (SELECT) utilitzant estrictament consultes preparades. |
| Com provar-ho | La persistència es prova des de la web: s'accedeix a `http://localhost:8115/reserva.php`, es fa una reserva, i posteriorment s'accedeix a `historial.php` per comprovar que les dades s'han guardat i es recuperen de la base de dades. |
| Evidències i fitxers a revisar | Schema a `database/schema.sql`, Configuració a `config/database.example.php` i `src/Database.php`, Lògica a `src/reserva.php` i `src/historial.php`, [AI log actual](docs/ai-log.md), i [Log verificació PDO](evidence/r2m9/verificacio.txt). |

## Com executar-lo

```bash
docker compose up -d
```

| Servei | Funció | Accés |
|---|---|---|
| **web** | Apache executa PHP i servix la web | http://localhost:8115/ |
| **db** | Base de dades MySQL | Interna (xarxa Docker) |
| **phpmyadmin** | Gestió visual de la BD | http://localhost:8215/ |

## Instruccions del Checkpoint de Persistència (BBDD)

S'ha implementat connexió a base de dades utilitzant **PDO** per garantir l'emmagatzematge de les reserves més enllà de la sessió del navegador.

**Preparació de l'entorn:**
Abans d'utilitzar l'aplicació, s'ha d'executar l'script `database/schema.sql` al servidor de base de dades (via PhpMyAdmin o línia de comandes) per crear la taula `reserves`. Les credencials d'accés han d'estar configurades al fitxer local `config/database.php` (no versionat).

**Comprovacions realitzades de BBDD:**
1. Es realitza un `INSERT` (Alta) vinculant les dades de l'usuari mitjançant paràmetres (`:nom`, `:estat`, etc.) per bloquejar atacs d'injecció SQL.
2. Es realitza un `SELECT` a la vista de l'historial per comprovar que les dades persisteixen físicament.

Tota la documentació de verificació es troba guardada a `evidence/r2m9/verificacio.txt`.

## Decisions tècniques i traçabilitat

- **Separació de Secrets:** El fitxer `config/database.php` (que conté la contrasenya real) s'ha afegit al `.gitignore`. Al repositori només es puja `config/database.example.php` complint amb les bones pràctiques de seguretat.
- **Consultes Preparades PDO:** L'ús exclusiu de `prepare()` i `execute()` evita injeccions SQL. Com a prova, si s'introdueix un nom com `Marc D'Alcoi`, la cometa simple no trenca la sentència SQL.
- **Classe Database Centralitzada:** Tota la instanciació de PDO es gestiona des de `App\Database::connect()`, evitant duplicar dades de connexió als diferents arxius de l'aplicació.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. L'històric acumulat de consultes anteriors es manté a `docs/ai-log-history.md`.

## Pròxim pas

De cara a la pròxima iteració (R3 - Arquitectura), la persistència evolucionarà cap a un **ORM (Object-Relational Mapping)** o un patró Repository formal per tractar les dades de la base de dades com a objectes autèntics, acompanyat d'un sistema de Migracions automatitzat per no dependre del `schema.sql` manual.