# Centre de Biomecànica Ciclista — R3M6

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R3M6 — Esdeveniments i correu |
| Directori del projecte | `r3/` |
| Què he fet | He ampliat l'acció protegida d'actualització de reserva (`PATCH /reserva/{reserva}`) emetent l'esdeveniment de domini `ReservaActualitzada` una vegada confirmat el canvi a la BBDD. Un listener (`EnviaCorreuReservaActualitzada`) reacciona enviant el correu Mailable `AvisReservaActualitzada` amb dades reals del domini al destinatari propietari. També he corregit el nom de ruta `reserva.store` pendent d'R3M5 i ho he cobert tot amb **20 proves automàtiques** (69 assercions). |
| Com provar-ho | Arrancar Sail a `r3/`, comprovar el registre amb `./vendor/bin/sail artisan event:list` i executar `./vendor/bin/sail test` per validar els 3 casos de correu (`Mail::fake()`) i la regressió completa. Opcionalment, revisar la bústia local Mailpit a `http://localhost:8025/` en editar una reserva al navegador. |
| Evidències i fitxers a revisar | Esdeveniment a [ReservaActualitzada.php](r3/app/Events/ReservaActualitzada.php), Listener a [EnviaCorreuReservaActualitzada.php](r3/app/Listeners/EnviaCorreuReservaActualitzada.php), Mailable a [AvisReservaActualitzada.php](r3/app/Mail/AvisReservaActualitzada.php), Vista correu a [reserva-actualitzada.blade.php](r3/resources/views/emails/reserva-actualitzada.blade.php), Controlador a [ReservaController.php](r3/app/Http/Controllers/ReservaController.php), Rutes a [web.php](r3/routes/web.php), Tests a [ReservaCorreuTest.php](r3/tests/Feature/ReservaCorreuTest.php) i [ReservaTest.php](r3/tests/Feature/ReservaTest.php), [AI log actual](docs/ai-log.md), i [Log verificació](evidence/r3m6/verificacio.txt). |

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
| **mailpit** | Bústia local de correu per a proves | http://localhost:8025/ |

Per aturar els serveis: `./vendor/bin/sail down`

## Instruccions del Checkpoint d'Esdeveniments i Correu (R3M6)

Aquest microrepte desacobla la notificació per correu de la lògica del controlador mitjançant el flux **Event → Listener → Mailable** sobre l'operació protegida `PATCH /reserva/{reserva}`.

**Comprovació del registre i execució de la suite completa:**
```bash
cd r3
./vendor/bin/sail artisan event:list
./vendor/bin/sail test
```

**Comprovacions realitzades (20 tests passats · 69 assercions):**
1. **Registre verificat (`event:list`):** `App\Events\ReservaActualitzada` apareix vinculat automàticament a `App\Listeners\EnviaCorreuReservaActualitzada@handle`.
2. **Cas d'èxit (1 únic correu al destinatari esperat):** Quan el propietari actualitza la seua reserva (`PATCH /reserva/{id}`), la BBDD guarda el canvi i `Mail::fake()` confirma `Mail::assertSentCount(1)` cap a l'adreça del propietari amb el nou estat.
3. **Cas d'error de validació (0 correus):** En enviar un estat invàlid, la validació atura l'operació abans d'emetre l'esdeveniment (`Mail::assertNothingSent()`).
4. **Cas d'accés denegat 403 (0 correus):** Un usuari autenticat que no és propietari rep `403 Forbidden` per `ReservaPolicy`, la BBDD queda intacta i no s'envia cap correu (`Mail::assertNothingSent()`).
5. **Regressió completa (R3M3, R3M4, R3M5):** `ReservaTest` (incloent `GET /reserva` verificant `route('reserva.store')`), `ReservaMantenimentTest` i `AuthAutoritzacioTest` passen tots en verd.

Tota la sortida real d'`event:list` i `./vendor/bin/sail test` es troba a `evidence/r3m6/verificacio.txt`.

## Decisions tècniques i traçabilitat

- **Emissió després de confirmar el canvi:** `event(new ReservaActualitzada($reserva))` s'executa a `ReservaController@update` estrictament després de `Gate::authorize()`, `$request->validate()` i `$reserva->update()`, garantint que mai s'envia un correu si falla l'autorització o la validació.
- **Auto-descobriment del Listener i càrrega segura:** Laravel vincula automàticament `EnviaCorreuReservaActualitzada` pel tipus de paràmetre a `handle(ReservaActualitzada $event)`. El listener empra `$event->reserva->loadMissing(['user', 'servei'])` per assegurar que les dades del domini estan disponibles a la plantilla del correu.
- **Transport local / simulat sense secrets:** Les proves funcionals usen `Mail::fake()`, i en desenvolupament el projecte usa el driver local (`log` a `r3/.env.example` o Mailpit a Sail) sense credencials SMTP reals.
- **Correcció d'R3M5:** S'ha afegit `->name('reserva.store')` a `Route::post('/reserva', ...)` a `r3/routes/web.php` i un test específic de `GET /reserva` perquè la vista `reserva.blade.php` resolga la ruta sense errors.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. L'històric acumulat de consultes anteriors es manté a `docs/ai-log-history.md`.

## Pròxim pas

En la iteració R3M7 (Estabilització i tancament tècnic), consolidarem la documentació final del projecte, la demo reproduïble, el mapa del que queda pendent i la revisió general del Repte 3.