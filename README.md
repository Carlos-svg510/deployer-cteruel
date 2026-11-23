# Centre de Biomecànica Ciclista — R3M5

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R3M5 — Autenticació, autorització i middleware |
| Directori del projecte | `r3/` |
| Què he fet | He eliminat la identitat provisional d'R3M3/R3M4 i he implementat **autenticació real** amb el guard de sessió de Laravel (`login` i `logout` per `POST`), **protecció de rutes** amb `middleware('auth')` i **autorització per registre** mitjançant `ReservaPolicy` (`Gate::authorize`), garantint que només el propietari puga editar o eliminar les seues reserves (HTTP 403 en cas contrari). També he netejat el formulari de reserva eliminant el camp redundant `nom_ciclista` en favor de la identitat autenticada. Tot cobert amb **16 proves automàtiques** (6 noves d'R3M5 + regressió d'R3M3 i R3M4). |
| Com provar-ho | Arrancar Sail a `r3/`, reconstruir BBDD amb `migrate:fresh --seed`, provar accés sense login a `/reserva`, iniciar sessió amb els usuaris demo (`anna@exemple.com` i `pere@exemple.com`, contrasenya `password123`) i comprovar el 403 en intentar editar una reserva aliena. Executar `./vendor/bin/sail test` dins de `r3/`. |
| Evidències i fitxers a revisar | Auth a [AuthController.php](r3/app/Http/Controllers/AuthController.php) i [login.blade.php](r3/resources/views/auth/login.blade.php), Policy a [ReservaPolicy.php](r3/app/Policies/ReservaPolicy.php), Rutes a [web.php](r3/routes/web.php), Controlador a [ReservaController.php](r3/app/Http/Controllers/ReservaController.php), Vistes a [reserva.blade.php](r3/resources/views/reserva.blade.php) i [historial-demo.blade.php](r3/resources/views/historial-demo.blade.php), Tests a [AuthAutoritzacioTest.php](r3/tests/Feature/AuthAutoritzacioTest.php), [ReservaMantenimentTest.php](r3/tests/Feature/ReservaMantenimentTest.php) i [ReservaTest.php](r3/tests/Feature/ReservaTest.php), [AI log actual](docs/ai-log.md), i [Log verificació i captures](evidence/r3m5/verificacio.txt). |

## Com executar-lo

```bash
cd r3
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
```
*Port configurat a `APP_PORT=8080` a l'arxiu `r3/.env` per evitar conflictes amb ports natius.*

| Servei | Funció | Accés |
|---|---|---|
| **web** | Laravel Sail executa l'aplicació (MVC) | http://localhost:8080/ |
| **db** | Base de dades MySQL (Sail) | Interna (xarxa Docker Sail) |

Per aturar els serveis: `./vendor/bin/sail down`

## Instruccions del Checkpoint d'Autenticació i Autorització (R3M5)

Aquest microrepte protegeix en servidor les operacions d'escriptura (`POST /reserva`, `GET /reserva/{reserva}/editar`, `PATCH /reserva/{reserva}`, `DELETE /reserva/{reserva}`) diferenciant autenticació, middleware i autorització.

**Usuaris demo reproduïbles (creats via Seeder, sense credencials personals):**

| Usuari | Correu | Contrasenya | Rol / Ús en proves |
|---|---|---|---|
| **Anna Martí** | `anna@exemple.com` | `password123` | Propietària de les seues reserves (cas autoritzat) |
| **Pere Gómez** | `pere@exemple.com` | `password123` | Usuari autenticat sense permís sobre reserves d'Anna (cas denegat 403) |

**Preparació de dades i execució de la suite completa de proves:**
```bash
cd r3
./vendor/bin/sail artisan migrate:fresh --seed
./vendor/bin/sail test
```

**Comprovacions realitzades (16 tests passats):**
1. **Convidat (sense autenticar):** Intentar accedir a `/reserva` o `/reserva/1/editar` redirigeix automàticament a `/login` gràcies al `middleware('auth')`.
2. **Login incorrecte:** Enviar credencials errònies a `POST /login` retorna error controlat sense iniciar sessió (`assertGuest`).
3. **Cas autoritzat:** Autenticat com `anna@exemple.com`, pot crear reserves associades a `$request->user()->id` i editar/eliminar les seues pròpies reserves. 4. **Cas denegat (HTTP 403):** Autenticat com `pere@exemple.com`, intentar accedir a `/reserva/1/editar`, `PATCH /reserva/1` o `DELETE /reserva/1` (d'Anna) retorna `403 Forbidden` per `ReservaPolicy` i la BBDD no sofreix cap canvi. 5. **Logout i invalidació:** `POST /logout` (amb `@csrf`) tanca la sessió, invalida el token i torna a bloquejar l'accés a `/reserva`. 6. **Regressió d'R3M3 i R3M4:** `ReservaTest` (2 tests) i `ReservaMantenimentTest` (6 tests) adaptats amb `actingAs()` continuen passant en verd.  Tota la sortida real dels tests i les captures (`login-demo.png`, `acces-denegat-403.png`) es troben a `evidence/r3m5/`.  ## Decisions tècniques i traçabilitat  - **Tres capes separades:** Autenticació (`Auth::attempt` / `Auth::logout` amb sessió regenerada), protecció de ruta (`middleware('auth')` i `middleware('guest')` a `r3/routes/web.php`) i autorització sobre el recurs (`ReservaPolicy` invocada amb `Gate::authorize()` a `ReservaController`). - **Protecció real en servidor:** A `historial-demo.blade.php` s'usa `@can('update', $reserva)` i `@can('delete', $reserva)` per coherència visual, però la decisió real sempre s'executa al servidor abans de modificar la BBDD. - **Eliminació d'identitat provisional i camp redundant:** S'ha eliminat `User::query()->value('id')` a `ReservaController@store` (usant ara `$request->user()->id`) i s'ha retirat el camp `nom_ciclista` del formulari perquè el nom ja prové de l'usuari autenticat.
- **Regressió verificada:** Les suites `ReservaTest` (R3M3) i `ReservaMantenimentTest` (R3M4) s'han adaptat amb `actingAs()` i continuen passant en verd juntament amb `AuthAutoritzacioTest`.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. L'històric acumulat de consultes anteriors es manté a `docs/ai-log-history.md`.

## Pròxim pas

En la iteració R3M6 (Qualitat i estabilització), consolidarem les validacions, la gestió d'errors i la bateria completa de proves automàtiques per deixar el projecte llest per al tancament tècnic d'R3M7.