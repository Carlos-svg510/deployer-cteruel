# Centre de Biomecànica Ciclista — R2M4

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R2M4 — Estat, sessió i cookies |
| Què he fet | He implementat un `bootstrap.php` per iniciar la sessió de forma segura. Ara es guarda un esborrany del formulari en `$_SESSION` per no perdre les dades si es navega a una altra pàgina. S'ha habilitat la invalidació d'eixe esborrany (neteja) i l'ús de `setcookie()` per recordar l'últim servei processat i recomanar-lo a la portada. També es llig `$_SERVER` per detectar el dispositiu. |
| Com provar-ho | Anar a `http://localhost:8115/reserva.php`. Omplir un camp, anar a una altra pestanya i tornar (avís d'esborrany). Acabar una reserva correctament i anar a "Inici" (recomanació per galeta). |
| Evidències i fitxers a revisar | Bootstrap a `src/bootstrap.php`, formulari i sessió a `src/reserva.php`, cookies a `src/index.php`, lògica a `src/regles.php`, [AI log actual](docs/ai-log.md), i [Log de proves](evidence/r2m4/verificacio.txt). |

## Com executar-lo

```bash
docker compose up -d
```

| Servei | Funció | Accés |
|---|---|---|
| **web** | Apache executa PHP i servix la web | http://localhost:8115/ |
| **db** | Base de dades MySQL | Interna (xarxa Docker) |
| **phpmyadmin** | Gestió visual de la BD | http://localhost:8215/ |

Per parar els serveis: `docker compose down`

## Com verificar-lo

Obri http://localhost:8115/reserva.php al navegador i realitza les següents comprovacions:

| Cas de prova | Acció / Entrada | Resultat esperat pel Servidor |
|---|---|---|
| **Conservació en Sessió** | Escriure el nom a "Reservar", canviar a la pàgina d'"Inici" i tornar a "Reservar" sense enviar el formulari. | Es recuperen les dades escrites mitjançant `$_SESSION` i apareix un cartell verd avisant de l'esborrany. |
| **Invalidació (Neteja)** | Fer clic al botó "Netejar formulari" de l'avís d'esborrany. | S'executa un `unset()` de la sessió i el formulari torna a estar completament buit. |
| **Recuperació per Cookie** | Completar una reserva amb èxit i anar a la pàgina d'Inici (`index.php`). | El sistema llig la galeta no sensible i mostra un requadre recomanant repetir l'últim servei reservat. |

Les evidències d'estos casos i les captures es troben a la carpeta `evidence/r2m4/`.

## Decisions tècniques i traçabilitat

- **Ruta Absoluta (Bootstrap):** S'ha definit una constant `BASE_PATH` a `src/bootstrap.php`. Açò centralitza l'inici de sessió i evita errors d'inclusió de rutes si els fitxers es mouen en un futur.
- **Diferenciació d'Estat:** S'utilitza l'estat temporal segur en servidor (`$_SESSION`) per a dades a mig omplir (esborrany de reserva), i memòria en client (`$_COOKIE`) exclusivament per a preferències no sensibles (recordar quin servei t'agrada).
- **Extracció de Lògica:** Seguint la recomanació docent, tota la validació de la pujada de fitxers s'ha desplaçat a `processarFitxerAdjunt()` dins de `src/regles.php`, netejant substancialment el controlador principal de `reserva.php`.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. Per tal de no sobrepassar els límits de lectura de l'avaluador automàtic, l'històric de consultes dels microreptes anteriors s'ha mogut a `docs/ai-log-history.md`.

## Pròxim pas

En R2M5 connectarem l'aplicació amb una operació d'autenticació real. Protegirem una operació del domini verificant una identitat mitjançant la comprovació de *hashes* de contrasenyes.