 # Centre de Biomecànica Ciclista — R3M4


El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.


## Microrepte actual


| Camp | Valor |

|---|---|

| Microrepte | R3M4 — Components de vista i manteniment d'un recurs |

| Què he fet | He implementat el manteniment complet del recurs `Reserva` reutilitzant un **component Blade anònim** (`<x-estat-badge>`) en dues vistes (`historial-demo.blade.php` i `reserva-editar.blade.php`), afegint l'edició parcial amb **PATCH** (`edit`/`update`) i l'eliminació controlada amb **DELETE** (`destroy`) protegida per regla de domini (no es poden esborrar reserves confirmades). Tot cobert amb **10 proves automàtiques** (6 noves d'R3M4 + regressió d'R3M3). |

| Com provar-ho | Arrancar Sail a `r3/`, obrir `http://localhost:8080/historial-demo`, editar una reserva (`PATCH`), intentar eliminar una confirmada (error roig) i eliminar una pendent (èxit). Executar `./vendor/bin/sail test` dins de `r3/` per validar els 10 tests (32 assercions). |

| Evidències i fitxers a revisar | Component a `r3/resources/views/components/estat-badge.blade.php`, Rutes a `r3/routes/web.php`, Controlador a `r3/app/Http/Controllers/ReservaController.php`, Vistes a `r3/resources/views/reserva-editar.blade.php` i `r3/resources/views/historial-demo.blade.php`, Tests a `r3/tests/Feature/ReservaMantenimentTest.php` i `r3/tests/Feature/ReservaTest.php`, [AI log actual](docs/ai-log.md), i [Log verificació i captures](evidence/r3m4/verificacio.txt). |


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


## Instruccions del Checkpoint de Manteniment i Components (R3M4)


Aquest microrepte amplia l'aplicació sobre el recurs existent `Reserva` reutilitzant l'estructura d'R3M3 i garantint la no regressió del primer flux.


**Preparació de dades i execució de la suite completa de proves:**

```bash

cd r3

./vendor/bin/sail artisan migrate:fresh --seed

./vendor/bin/sail test

```


**Comprovacions realitzades (10 tests passats · 32 assercions):**

    **Component reutilitzat en 2 vistes:** `<x-estat-badge :estat="$reserva->estat" />` rep l'estat explícitament via `@props(['estat'])` i es renderitza tant al llistat (`GET /historial-demo`) com a l'edició (`GET /reserva/{reserva}/editar`).
    **Actualització parcial (`PATCH /reserva/{reserva}`):** Valida `servei_id` (`exists:serveis,id`) i `estat` (`in:Pendent,Confirmada,Cancel·lada`). En cas vàlid, actualitza la BBDD i redirigeix amb missatge flash; en cas invàlid, mostra errors conservant valors (`old()`) sense modificar la BBDD.
    **Eliminació controlada (`DELETE /reserva/{reserva}`):** Permet eliminar reserves en estat `Pendent` o `Cancel·lada` (`assertDatabaseMissing`), però bloqueja al servidor l'eliminació de reserves en estat `Confirmada` retornant un missatge flash d'error i deixant la fila intacta.
    **Recurs inexistent (HTTP 404):** Peticions `GET`, `PATCH` i `DELETE` a `/reserva/9999` retornen `404 Not Found` automàticament mitjançant *Route Model Binding*.
    **Regressió d'R3M3:** `ReservaTest` torna a executar-se en verd verificant l'alta de reserves (`POST /reserva`) i demostrant amb `assertDatabaseCount('reserves', 0)` que una entrada invàlida no deixa registres parcials. 


Tota la sortida real dels tests i les captures (`editar-patch.png`, `eliminar-denegat.png`) es troben a `evidence/r3m4/`.


## Decisions tècniques i traçabilitat


    **Semàntica HTTP (`PATCH` vs `PUT` i `DELETE`):** S'empra `PATCH` perquè l'edició modifica parcialment els camps editables (`servei_id` i `estat`) sense substituir la representació completa de la reserva. Els canvis d'estat (com passar a `Cancel·lada`) es fan amb `PATCH`, reservant `DELETE` exclusivament per eliminar físicament un recurs permés.
    **Mecanisme Server-Rendered:** Com que els formularis HTML només envien `GET` i `POST`, s'usa el *method spoofing* natiu de Laravel amb `@method('PATCH')` i `@method('DELETE')` juntament amb la protecció obligatòria `@csrf`.
    **Regla d'eliminació al servidor:** La restricció que impedix esborrar reserves confirmades s'aplica a `ReservaController@destroy` (`str_contains($reserva->estat, 'Confirm')`), garantint la integritat encara que algú envie una petició directa saltant-se la vista.
    **Atomicitat sense transacció artificial:** Tant l'actualització (`update`) com l'eliminació (`delete`) afecten una única fila de la taula `reserves`, operació ja atòmica en MySQL, per la qual cosa no cal afegir una transacció manual innecessària.
    **Identitat temporal robusta en tests:** A `ReservaController@store` s'ha substituït el `user_id = 1` fix per `User::query()->value('id')` per evitar errors de clau forana quan `RefreshDatabase` en MySQL no reinicia el `AUTO_INCREMENT` entre tests. 


## Registre d'ús d'IA


Registrat a `docs/ai-log.md`. L'històric acumulat de consultes anteriors es manté a `docs/ai-log-history.md`.


## Pròxim pas


En la iteració R3M5 (Autenticació i autorització), substituirem la identitat temporal pel sistema real de login i logout de Laravel, protegint les rutes amb middleware i assegurant que cada usuari només puga consultar, editar o eliminar les seues pròpies reserves. 