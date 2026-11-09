# Centre de Biomecànica Ciclista — R3M1

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R3M1 — Arrencada del nou projecte (Framework) |
| Què he fet | He deixat preparada l'estructura base usant **Laravel**. S'ha configurat Docker (Sail), un `.env.example` sense secrets, i s'ha creat una ruta de demostració que recorre tota l'arquitectura MVC (Ruta -> Controlador -> Servei -> Vista Blade). També he documentat els casos d'ús i l'esquema de canvi de R2 a R3. |
| Com provar-ho | Tindre els ports lliures, arrancar Sail i entrar a `http://localhost/recorregut?nom=Profe`. S'ha de veure la vista renderitzada correctament. |
| Evidències i fitxers a revisar | Codi a `r3/`, `.env.example`, rutes a `r3/routes/web.php`, [AI log actual](docs/ai-log.md), i [Log de verificació](evidence/r3m1/verificacio.txt). |

## Com executar-lo

```bash
cd r3
./vendor/bin/sail up -d
```
*Si et dona error el port 80, pots canviar `APP_PORT=8080` a l'arxiu `r3/.env`.*

| Servei | Funció | Accés |
|---|---|---|
| **web** | Laravel Sail executa l'aplicació | http://localhost/ (o el port configurat) |
| **db** | Base de dades MySQL (Sail) | Interna (xarxa Docker) |

Per aturar els serveis: `./vendor/bin/sail down`

## Instruccions del Checkpoint de Framework (R3M1)

S'ha implementat un recorregut inicial per demostrar la correcta arrencada del framework Laravel i la seua arquitectura MVC, abans de començar a migrar tota la lògica de negoci.

**Preparació de l'entorn:**
El projecte s'ha dissenyat per ser 100% reproduïble. Qualsevol membre de l'equip només ha de clonar el repositori, copiar el `.env.example` a `.env` i executar `sail up -d`. Cap contrasenya real ha estat versionada al `.env.example`.

**Comprovacions realitzades:**
1. Es realitza una petició a la ruta `/recorregut?nom=Carlos`.
2. El `RecorregutController` rep la petició, crida a un `RecorregutService` aïllat per calcular la salutació i retorna una vista Blade.

Tota la documentació de verificació d'aquest recorregut es troba guardada a `evidence/r3m1/verificacio.txt`.

## Decisions tècniques i traçabilitat

- **Framework triat:** S'ha elegit **Laravel (PHP)** enfront d'altres alternatives com Node.js/Express, ja que Laravel ens proporciona convencions MVC estrictes des de l'inici, un ORM molt potent (Eloquent) i sistemes integrats d'autenticació necessaris per al nostre domini de reserves.
- **Esquema Abans (R2) / Després (R3):** En R2 cridàvem directament al fitxer físic (`reserva.php`) amb tota la lògica barrejada. En R3 (Laravel) es declara la ruta a `web.php`, es delega al `Controller`, s'extreu la regla de negoci a un `Service` i es renderitza amb plantilles `Blade`.
- **2 Casos d'Ús definits per a R3:** 
  1. *Crear una reserva (Server-rendered):* Formulari amb validació de catàleg i fitxer associat a l'usuari.
  2. *Gestionar cicle:* Cancel·lar una reserva des de l'historial actualitzant el seu estat a la base de dades.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. L'històric acumulat de consultes anteriors es manté a `docs/ai-log-history.md`.

## Pròxim pas

De cara a la pròxima iteració (R3M2 - Persistència), es configuraran les Migracions de Laravel per estructurar la base de dades per codi, i es crearan els Models Eloquent i els Seeders per poblar l'aplicació amb dades de prova automàtiques.