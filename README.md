# Centre de Biomecànica Ciclista — R3M2

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R3M2 — Persistència mínima amb migracions i seeders |
| Què he fet | He estructurat la persistència real en Laravel. He creat les **Migracions** per definir l'esquema de BBDD per codi (Usuaris, Serveis, Reserves), els **Models Eloquent** amb les relacions (`hasMany`, `belongsTo`) i els **Seeders** per poblar la base de dades automàticament. A més, he muntat un flux de lectura per demostrar que les dades s'extrauen correctament de MySQL. |
| Com provar-ho | Accedir a la web: `http://localhost:8080/historial-demo` (Port 8080 de Sail). S'hi veurà el catàleg de serveis i les reserves generades automàticament per la base de dades via Eloquent. |
| Evidències i fitxers a revisar | Migracions a `r3/database/migrations/`, Models a `r3/app/Models/`, Seeders a `r3/database/seeders/`, Controlador a `r3/app/Http/Controllers/HistorialDemoController.php`, [AI log actual](docs/ai-log.md), i [Log verificació](evidence/r3m2/verificacio.txt). |

## Com executar el projecte (Nova Arquitectura R3)

L'aplicació ha sigut migrada a **Laravel Sail** (que gestiona els seus propis contenidors Docker). S'ha configurat per utilitzar el port 8080 local per evitar conflictes de xarxa amb instal·lacions Apache natives. Tota l'arquitectura del Repte 3 resideix dins del directori `r3/`.

**Ordres completes de preparació i arrencada en un clon net:**
```bash
cd r3
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
```

| Servei | Funció | Accés |
|---|---|---|
| **web** | Laravel Sail executa l'aplicació (MVC) | http://localhost:8080/ |
| **db** | Base de dades MySQL dedicada per a Laravel | Interna (xarxa Docker Sail) |

Per aturar els serveis del framework: `./vendor/bin/sail down`

## Instruccions del Checkpoint de Persistència (BBDD)

S'ha automatitzat completament la base de dades mitjançant codi PHP, eliminant la dependència de crear taules a mà via PhpMyAdmin o `.sql` manuals com en R2.

**Reconstrucció de la BBDD i dades de prova:**
Per recrear la base de dades des de zero i omplir-la amb els usuaris, serveis i reserves de prova (seeders), executa aquesta comanda des de la carpeta `r3`:
```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

**Comprovacions realitzades de BBDD:**
1. Les migracions han creat les taules correctament (sense errors a la consola).
2. S'ha comprovat que Eloquent llegeix les dades i carrega les relacions al `HistorialDemoController` (`Reserva::with(['user', 'servei'])->get()`), enviant-les a una vista de demostració que funciona com a llistat inicial.

Tota la documentació de verificació, incloent l'evidència de resposta, es troba guardada a `evidence/r3m2/verificacio.txt`.

## Decisions tècniques i traçabilitat

- **Esquema Relacional (Models Eloquent):** S'ha definit que un `User` té moltes `Reserva`, un `Servei` té moltes `Reserva`, i una `Reserva` pertany a tots dos (`belongsTo`). Això reflecteix fidelment el negoci de la clínica ciclista. S'ha forçat manualment el nom de les taules amb `protected $table` per evitar les traduccions automàtiques de l'ORM.
- **Dades Reproduïbles (Seeders):** S'han creat `ServeiSeeder` i `ReservaSeeder` per no dependre mai de dades introduïdes manualment. Qualsevol membre de l'equip pot tindre el mateix entorn de proves en un segon.
- **Lectura Real (ORM vs Arrays R2):** S'ha abandonat la gestió de JSON i `CatalegServeis` hardcodejat de R2M8. Ara la informació flueix de la BBDD a través d'Eloquent.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. L'històric acumulat de consultes anteriors es manté a `docs/ai-log-history.md`.

## Pròxim pas

En l'iteració R3M3 (Primer cas d'ús complet), connectarem un formulari complet de frontend creat amb plantilles Blade cap al backend, farem validacions (`Form Requests`) i guardarem la nova reserva oficialment a la base de dades.