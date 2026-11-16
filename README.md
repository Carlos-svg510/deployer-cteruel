# Centre de Biomecànica Ciclista — R3M3

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R3M3 — Primer cas d'ús complet (Server-rendered) |
| Què he fet | He migrat a Laravel el flux principal de "Crear una Reserva". He dissenyat la **Ruta**, el **Controlador** (amb validacions delegades al framework), la creació en BBDD via **Model Eloquent**, i la **Vista** Blade (amb protecció CSRF i missatges d'error dinàmics). Quan la reserva es crea, redirigeix a l'historial amb un *flash message* d'èxit. |
| Com provar-ho | Accedir a la web: `http://localhost:8080/reserva` (Port 8080 de Sail). Enviar el formulari buit per provar les validacions. Després, emplenar-lo per comprovar la inserció i redirecció cap a l'historial. |
| Evidències i fitxers a revisar | Controlador a `r3/app/Http/Controllers/ReservaController.php`, Vistes a `r3/resources/views/reserva.blade.php`, Rutes a `r3/routes/web.php`, [AI log actual](docs/ai-log.md), i [Log verificació End-to-End](evidence/r3m3/verificacio.txt). |

## Com executar-lo

```bash
cd r3
./vendor/bin/sail up -d
```
*Port configurat a `APP_PORT=8080` a l'arxiu `r3/.env` per evitar conflictes amb ports natius.*

| Servei | Funció | Accés |
|---|---|---|
| **web** | Laravel Sail executa l'aplicació | http://localhost:8080/ |
| **db** | Base de dades MySQL (Sail) | Interna (xarxa Docker Sail) |

Per aturar els serveis: `./vendor/bin/sail down`

## Instruccions del Checkpoint de Flux Complet (End-to-End)

Aquest repte consolida el primer flux real del projecte travessant totes les capes arquitectòniques del Framework (Ruta -> Controlador -> ORM/Model -> Vista Blade).

**Preparació (Cas que les taules estiguen buides):**
Si s'acaba de clonar el repositori, pobla els serveis necessaris llançant:
```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

**Comprovacions realitzades pel flux (Server-rendered):**
1. **Validació automàtica:** El controlador empra `$request->validate()` i refusa l'enviament si les dades falten o si l'ID del servei no existeix a la base de dades. Els errors són retornats a la vista automàticament sense perdre la informació repoblada amb `old()`.
2. **Alta a BBDD:** Un cop superada la validació, s'usa Eloquent per guardar la dada vinculant-la al `user_id = 1` (a l'espera del sistema d'autenticació en R3M5).
3. **Resolució de flux:** La petició no queda morta; s'executa un redirect cap a `/historial-demo` passant informació temporal per sessió (`->with('success')`).

Tota la documentació de verificació del cas feliç i negatiu es troba a `evidence/r3m3/verificacio.txt`.

## Decisions tècniques i traçabilitat

- **Frontera del Controlador:** A diferència de R2 on tota la lògica s'agrupava a `reserva.php`, ací el `ReservaController` només gestiona les capçaleres i coordenades HTTP (rep, filtra dades i redirigeix).
- **Protecció CSRF:** El framework protegeix la mutació d'estat de forma nativa a la directiva `@csrf` inclosa en el `.blade.php`.
- **Simplificació de lectura:** El desplegable del formulari de reserva s'alimenta fent un `Servei::all()` enviat des del mètode `create()`, abandonant l'ús de classes i arrays estàtics de R2.
- **Ajornament del Fitxer i Auth:** Seguint la guia del professorat per a aquest punt, s'ha prioritzat el tancament net del flux sense imatges ni sistema d'usuaris per protegir la base del codi; això s'abordarà en les sessions R3M4 i R3M5.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. L'històric acumulat de consultes anteriors es manté a `docs/ai-log-history.md`.

## Pròxim pas

En la iteració R3M4 (Segon cas d'ús o ampliació), completarem el cicle de vida de la reserva permetent una modificació de persistència real com, per exemple, cancel·lar una reserva pendent des de l'historial.