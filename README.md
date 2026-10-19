# Centre de Biomecànica Ciclista — R2M6

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R2M6 — Mini API d'autenticació per a client |
| Què he fet | He creat una subcarpeta `/api` amb dos endpoints que parlen exclusivament en JSON per facilitar el pont amb DWEC. `/api/login.php` rep credencials, les valida contra el backend ja existent i retorna un token. `/api/me.php` requereix eixe token per Bearer per retornar les dades del perfil segur. |
| Com provar-ho | Amb eines externes (CURL/Postman). Fes un POST a `login.php` amb el teu usuari per rebre el token. Després fes un GET a `me.php` passant el token a la capçalera `Authorization`. |
| Evidències i fitxers a revisar | Nucli API a `src/api/login.php` i `src/api/me.php`, millores d'auth a `src/auth.php`, vista separada a `src/403.php`, [AI log actual](docs/ai-log.md), i [Log de proves curl](evidence/r2m6/verificacio.txt). |

## Com executar-lo

```bash
docker compose up -d
```

| Servei | Funció | Accés |
|---|---|---|
| **web** | Apache executa PHP i servix l'API | http://localhost:8115/api/ |
| **db** | Base de dades MySQL | Interna (xarxa Docker) |
| **phpmyadmin** | Gestió visual de la BD | http://localhost:8215/ |

Per parar els serveis: `docker compose down`

## Com verificar-lo

Executa eines externes (com `curl` des de la terminal) i realitza les següents comprovacions:

| Cas de prova | Acció / Entrada | Resultat esperat pel Servidor |
|---|---|---|
| **Login Incorrecte** | POST a `login.php` amb usuari o contrasenya erronis. | Retorna HTTP 401 i un JSON amb l'error `{"error": "Credencials incorrectes"}`. |
| **Login Correcte** | POST a `login.php` amb les credencials correctes de l'usuari. | Retorna HTTP 200 i el JSON `{"missatge": "...", "token": "..."}`. El token es guarda al servidor. |
| **Ruta Protegida Denegada** | GET a `me.php` sense enviar token o amb un token fals. | Retorna HTTP 401 i l'error de falta de token Bearer. No mostra dades. |
| **Ruta Protegida Permesa** | GET a `me.php` afegint la capçalera `Authorization: Bearer <TOKEN>`. | El servidor valida el token i retorna HTTP 200 amb el JSON de l'usuari `{"email": "...", "nom": "...", "rol": "ciclista"}` (sense exposar mai la contrasenya o hash). |

Les evidències d'estos casos i les captures del terminal es troben a la carpeta `evidence/r2m6/`.

## Contracte per a DWEC (Documentació de l'API)

**URL Base:** `http://localhost:8115/api`
**Usuari Demo:** Registrat prèviament per la web (`registre.php`) com a `demo@batoi.com` amb password `123456`.

1. **POST /login.php**
   - **Body esperat (JSON):** `{"email": "demo@batoi.com", "password": "..."}`
   - **Resposta 200 OK:** `{"missatge": "Login correcte", "token": "abc123..."}`
   - **Resposta 401 Unauthorized:** `{"error": "Credencials incorrectes"}`

2. **GET /me.php**
   - **Headers requerits:** `Authorization: Bearer <token>`
   - **Resposta 200 OK:** `{"email": "demo@batoi.com", "nom": "Usuari Demo", "rol": "ciclista"}`
   - **Resposta 401 Unauthorized:** `{"error": "Accés denegat..."}`

**Limitacions conegudes:** El token és una cadena simple del servidor, no un JWT autònom. Encara no s'han definit regles estrictes de CORS per a dominis externs.

## Decisions tècniques i traçabilitat

- **Respostes JSON Estrictes:** Els endpoints estableixen forçosament la capçalera `Content-Type: application/json` i empren `http_response_code()` per dialogar amb els estàndards esperats per un client JavaScript.
- **Seguretat de Dades:** L'API de perfil (`me.php`) filtra estrictament la informació que retorna, assegurant-se de no exposar sota cap concepte l'atribut `hash` de l'estructura d'usuaris.
- **Refactorització de Deute Tècnic (R2M5):** S'han resolt els avisos de bones pràctiques del microrepte anterior: ara el registre valida el format de l'email i la longitud de la contrasenya abans de generar el hash, i el missatge 403 s'ha extret a una plantilla independent (`src/403.php`) per netejar la lògica de `auth.php`.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. Per tal de no sobrepassar els límits de lectura de l'avaluador automàtic, l'històric de consultes dels microreptes anteriors es manté arxivat a `docs/ai-log-history.md`.

## Pròxim pas

En R2M7 aplicarem tècniques de prova, depuració i construirem un checkpoint tècnic sòlid provant tot el flux automatitzat.