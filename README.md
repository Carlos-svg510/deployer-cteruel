# Centre de Biomecànica Ciclista — R3M7

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R3M7 — Estabilització i tancament tècnic |
| Directori del projecte | `r3/` |
| Què he fet | He tancat i estabilitzat el Repte 3 sobre **Laravel** deixant el projecte 100% reproduïble des d'una còpia neta. He localitzat el flux de creació de reserva (`GET /reserva` i `POST /reserva`) en dos idiomes (**valencià `ca`** i **castellà `es`**) mitjançant catàlegs natius (`r3/lang/`), he verificat la regressió completa sense incidències (**22 proves automàtiques · 89 assercions**), i he documentat la demo, les decisions tècniques, l'estat honest (migrat/adaptat/pendent) i el backlog cap a R4. |
| Com provar-ho | Seguir les ordres d'arrencada neta a `r3/`, executar `./vendor/bin/sail artisan migrate:fresh --seed` i llançar `./vendor/bin/sail test` (22 tests, 89 assercions en verd). Per provar els dos idiomes aïlladament: `./vendor/bin/sail artisan test --filter ReservaLocalitzacioTest`. |
| Evidències i fitxers a revisar | Catàlegs d'idioma a [ca/reserves.php](r3/lang/ca/reserves.php) i [es/reserves.php](r3/lang/es/reserves.php), Vista localitzada a [reserva.blade.php](r3/resources/views/reserva.blade.php), Controlador a [ReservaController.php](r3/app/Http/Controllers/ReservaController.php), Auth i Policy a [AuthController.php](r3/app/Http/Controllers/AuthController.php) i [ReservaPolicy.php](r3/app/Policies/ReservaPolicy.php), Esdeveniment/Correu a [ReservaActualitzada.php](r3/app/Events/ReservaActualitzada.php), [EnviaCorreuReservaActualitzada.php](r3/app/Listeners/EnviaCorreuReservaActualitzada.php) i [AvisReservaActualitzada.php](r3/app/Mail/AvisReservaActualitzada.php), Component a [estat-badge.blade.php](r3/resources/views/components/estat-badge.blade.php), Rutes a [web.php](r3/routes/web.php), Configuració a [.env.example](r3/.env.example), Tests a [ReservaLocalitzacioTest.php](r3/tests/Feature/ReservaLocalitzacioTest.php), [ReservaCorreuTest.php](r3/tests/Feature/ReservaCorreuTest.php), [AuthAutoritzacioTest.php](r3/tests/Feature/AuthAutoritzacioTest.php), [ReservaMantenimentTest.php](r3/tests/Feature/ReservaMantenimentTest.php) i [ReservaTest.php](r3/tests/Feature/ReservaTest.php), [AI log actual](docs/ai-log.md), i [Log verificació](evidence/r3m7/verificacio.txt). |

## Com executar-lo des d'una còpia neta

**Requisits previs:** Docker i Docker Compose operatius (no cal tindre PHP ni Composer instal·lats a l'amfitrió).

**1. Preparar configuració i dependències (`vendor/` no està versionat):**
```bash
cd r3
cp .env.example .env
grep -q '^APP_PORT=' .env || echo 'APP_PORT=8080' >> .env
docker run --rm \
  --user "$(id -u):$(id -g)" \
  -e COMPOSER_HOME=/tmp/composer \
  --mount "type=bind,source=$PWD,target=/app" \
  -w /app \
  composer:2 install --ignore-platform-reqs --no-scripts
```
*Nota: `r3/.env.example` no conté secrets reals i inclou `APP_LOCALE=ca` i `APP_FALLBACK_LOCALE=ca`. El port s'assigna a `APP_PORT=8080` per evitar conflictes amb el port 80.*

**2. Arrancar serveis, generar clau i reconstruir la BBDD amb dades demo:**
```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate:fresh --seed
```

| Servei | Funció | Accés |
|---|---|---|
| **web** | Laravel Sail executa l'aplicació (MVC) | http://localhost:8080/ |
| **db** | Base de dades MySQL (Sail) | Interna (xarxa Docker Sail) |
| **mailpit** | Bústia local de correu per a proves | http://localhost:8025/ |

Per aturar els serveis: `./vendor/bin/sail down`

## Usuaris demo i credencials (Seeder)

Les dades inicials es carreguen automàticament amb `ServeiSeeder` (3 serveis ciclistes) i `ReservaSeeder` (2 usuaris demo i 3 reserves en estats diferents). No hi ha credencials personals versionades.

| Usuari | Correu | Contrasenya | Ús en proves |
|---|---|---|---|
| **Anna Martí** | `anna@exemple.com` | `password123` | Propietària de reserves (cas autoritzat) |
| **Pere Gómez** | `pere@exemple.com` | `password123` | Usuari autenticat sense permís sobre reserves d'Anna (cas denegat 403) |

## Fluxos implementats i comprovació reproduïble

1. **Flux 1 — Crear reserva (Server-rendered, migrat d'R2 · R3M3):**
   - Accedir a `GET /reserva` (requereix login).
   - **Cas negatiu:** enviar formulari buit -> error de validació traduït, 0 registres nous a `reserves`.
   - **Cas positiu:** triar servei existent -> `POST /reserva` (`@csrf`), alta Eloquent associada a `$request->user()->id` i redirecció a `/historial-demo` amb missatge flash.
2. **Flux 2 — Manteniment de reserva i component Blade (R3M4):**
   - El component `<x-estat-badge :estat="$reserva->estat" />` es reutilitza a `/historial-demo` i `/reserva/{reserva}/editar`.
   - **Actualització (`PATCH /reserva/{reserva}`):** valida `servei_id` i `estat` (`Pendent`, `Confirmada`, `Cancel·lada`) usant `@method('PATCH')`.
   - **Eliminació controlada (`DELETE /reserva/{reserva}`):** permet esborrar pendents/cancel·lades, però el servidor bloqueja eliminar reserves `Confirmada`.
   - **404:** qualsevol accés a `/reserva/9999` retorna `404 Not Found` via *Route Model Binding*.
3. **Protecció d'accés (R3M5):**
   - `middleware('auth')` protegeix `/reserva`, `/reserva/{reserva}/editar`, `PATCH`, `DELETE` i `POST /logout` (convidats redirigits a `/login`).
   - `ReservaPolicy` (`Gate::authorize`) restringeix `edit`, `update` i `destroy` al propietari (`$user->id === $reserva->user_id`), retornant `403 Forbidden` sense alterar la BBDD si ho intenta un altre usuari.
4. **Esdeveniments i correu (R3M6):**
   - En confirmar-se `PATCH /reserva/{reserva}`, s'emet `ReservaActualitzada` -> `EnviaCorreuReservaActualitzada` -> `AvisReservaActualitzada` al correu del propietari.
   - Comprovació del registre: `./vendor/bin/sail artisan event:list`.
5. **Localització en dos idiomes (`ca` i `es` · R3M7):**
   - El flux `/reserva` extrau títol, etiquetes, botó, enllaç, errors de validació i confirmació d'èxit dels catàlegs `r3/lang/ca/reserves.php` i `r3/lang/es/reserves.php`.
   - **Com activar cada idioma en manual:** canviar `APP_LOCALE=ca` o `APP_LOCALE=es` a `r3/.env` i recarregar `http://localhost:8080/reserva`.
   - **Prova automàtica dels dos idiomes:** `./vendor/bin/sail artisan test --filter ReservaLocalitzacioTest` (comprova vista, error traduït amb 0 files a BBDD i èxit traduït amb 1 fila a BBDD en `ca` i en `es`).

## Suite de proves i regressió final

```bash
cd r3
./vendor/bin/sail test
```

**Resultat verificat (22 tests passats · 89 assercions · 0 incidències):**
- `AuthAutoritzacioTest` (6 passed): convidat, login KO/OK, propietari OK, 403 + BBDD intacta, logout.
- `ReservaCorreuTest` (3 passed): `Mail::fake()` amb 1 correu en èxit, 0 en error de validació i 0 en 403.
- `ReservaLocalitzacioTest` (2 passed): flux complet localitzat en valencià (`ca`) i castellà (`es`) amb comprovació de BBDD.
- `ReservaMantenimentTest` (6 passed): component en 2 vistes, PATCH OK/KO, DELETE permés/denegat, 404.
- `ReservaTest` (3 passed): `GET /reserva`, alta vàlida i alta buida amb `assertDatabaseCount(0)`.
- `ExampleTest` (2 passed).

Tota l'eixida completa es troba a [evidence/r3m7/verificacio.txt](evidence/r3m7/verificacio.txt).

## Decisions tècniques i traçabilitat

- **Stack (Laravel + Sail):** Triat per les convencions MVC clares, Eloquent ORM, migracions/seeders reproduïbles, autenticació de sessió, Policies i localització nativa sense dependències externes.
- **Separació de responsabilitats:** Rutes a `r3/routes/web.php`, coordinació HTTP a controladors, autorització a `ReservaPolicy`, notificació desacoblada via `Event -> Listener -> Mailable` i presentació reutilitzable amb components Blade (`<x-estat-badge>`).
- **Persistència reproduïble:** Abandonat el `schema.sql` manual i arrays estàtics d'R2 en favor de migracions versionades i seeders idempotents (`migrate:fresh --seed`).
- **Localització sense sobreenginyeria:** S'han usat fitxers PHP estàndard a `r3/lang/{ca,es}/reserves.php` amb `__('reserves....')`, deixant un selector visual d'idioma com a millora futura opcional.

## Estat del projecte: Migrat, Adaptat i Pendent

| Estat | Elements |
|---|---|
| **Migrat d'R2** | Catàleg de serveis en BBDD, alta de reserva amb validació i protecció CSRF, llistat d'historial amb dades relacionades, autenticació de sessió (login/logout) i control d'accés en servidor. |
| **Adaptat / Ampliat en R3** | Arquitectura MVC en Laravel, ORM Eloquent amb relacions (`hasMany`/`belongsTo`), migracions i seeders, component Blade reutilitzable (`<x-estat-badge>`), edició `PATCH`, eliminació controlada `DELETE` amb regla de domini, `ReservaPolicy` (403), notificació per correu (`Event -> Listener -> Mailable`) i localització `ca`/`es` amb 22 tests Feature. |
| **Pendent (Fora d'abast R3)** | Pujada i gestió de fitxers adjunts en reserves, registre públic i recuperació de contrasenya, rols d'administrador/fisioterapeuta, selector visual d'idioma i API REST per a clients externs (R4). |

## Guió de demo (5–7 minuts)

1. **Reconstrucció des de zero (1 min):** Executar `./vendor/bin/sail artisan migrate:fresh --seed` i mostrar `/historial-demo` amb els serveis i reserves carregades.
2. **Protecció d'accés i Flux 1 (1,5 min):** Intentar entrar a `/reserva` sense sessió (redirigeix a `/login`), iniciar sessió com `anna@exemple.com`, provocar error buit i crear una reserva vàlida.
3. **Flux 2, Component i Correu (1,5 min):** Editar la reserva (`PATCH`, mostrant `<x-estat-badge>`), comprovar el correu a Mailpit (`http://localhost:8025/`), intentar esborrar una reserva `Confirmada` (error roig) i esborrar una `Pendent`.
4. **Autorització 403 i Logout (1 min):** Tancar sessió, entrar com `pere@exemple.com` i accedir a `/reserva/1/editar` (HTTP 403).
5. **Localització i Regressió (1 min):** Executar `./vendor/bin/sail test` mostrant els 22 tests en verd, destacant `ReservaLocalitzacioTest` (`ca` i `es`).

## Registre d'ús d'IA

Registrat a [docs/ai-log.md](docs/ai-log.md). L'històric acumulat de consultes anteriors es manté a [docs/ai-log-history.md](docs/ai-log-history.md).

## Pròxim pas (Backlog cap a R4)

Per iniciar el Repte 4 (API REST i consum desacoblat), el primer recurs candidat sense implementar encara és:
- **`GET /api/v1/serveis`**: exposició en JSON del catàleg de serveis existents a la taula `serveis` mitjançant un `ApiResource` de Laravel, seguida de `GET /api/v1/reserves` protegit amb tokens (Sanctum) reutilitzant `ReservaPolicy`.