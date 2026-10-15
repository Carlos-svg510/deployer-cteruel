# Centre de Biomecànica Ciclista — R2M5

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R2M5 — Autenticació i funcionalitat protegida |
| Què he fet | He implementat un sistema complet d'autenticació: registre d'usuaris (guardant contrasenyes exclusivament com a hash), login amb verificació d'eixe hash en servidor i logout. S'ha protegit l'operació principal (el formulari de reserves) de manera que el servidor bloqueja l'accés amb un error HTTP 403 si l'usuari no té la sessió iniciada. |
| Com provar-ho | Intentar entrar directament a `http://localhost:8115/reserva.php` (s'hauria de denegar). Després, crear un compte a `registre.php`, fer login a `login.php` i veure com ara sí es pot entrar a fer la reserva. |
| Evidències i fitxers a revisar | Nucli d'autenticació a `src/auth.php`, login i registre a `src/login.php` i `src/registre.php`, protecció aplicada a `src/reserva.php`, [AI log actual](docs/ai-log.md), i [Log de proves](evidence/r2m5/verificacio.txt). |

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

Obri el navegador i realitza les següents comprovacions:

| Cas de prova | Acció / Entrada | Resultat esperat pel Servidor |
|---|---|---|
| **Accés Denegat (Sense auth)** | Intentar anar directament a l'URL de `reserva.php` sense haver iniciat sessió. | La funció `requereixLogin()` atura l'execució, retorna un codi d'estat 403 i mostra un missatge bloquejant la pantalla. |
| **Registre i Hash segur** | Anar a la pestanya de Registre i crear un usuari nou (correu, nom i contrasenya). | El sistema crea l'usuari i guarda la contrasenya únicament com a Hash irreversible (`password_hash`) dins l'estructura temporal `usuaris.json`. |
| **Accés Permés i Logout** | Iniciar sessió a `login.php` amb les credencials correctes i intentar reservar. | El servidor valida el login (`password_verify`), la navegació et saluda i es desbloqueja la ruta `reserva.php`. En polsar "Eixir", la sessió es destrueix i l'accés es bloqueja de nou. |

Les evidències d'estos casos i les captures es troben a la carpeta `evidence/r2m5/`.

## Decisions tècniques i traçabilitat

- **Autorització Reial (Backend):** La protecció de la reserva s'aplica cridant la funció `requereixLogin()` just a l'inici del controlador `reserva.php`, aturant l'execució d'arrel. Així garantim que la seguretat resideix al servidor i no simplement ocultant un botó en el frontend HTML.
- **Emmagatzematge Segur:** No es guarden contrasenyes en text pla enlloc. S'ha establert un fitxer `usuaris.json` (com a estructura de dades sol·licitada pel microrepte) on s'emmagatzemen exclusivament els hashes.
- **Sessió Mínima:** Només es desen en `$_SESSION` l'identificador necessari (`user_id`) i el nom per poder saludar l'usuari, mai dades sensibles globals.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. Per tal de no sobrepassar els límits de lectura de l'avaluador automàtic, l'històric de consultes dels microreptes anteriors es manté arxivat a `docs/ai-log-history.md`.

## Pròxim pas

En R2M6 ampliarem l'autenticació creant una mini API perquè clients externs (DWEC) puguen validar les credencials i rebre respostes en format JSON.