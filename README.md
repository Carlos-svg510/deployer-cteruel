# Centre de Biomecànica Ciclista — R2M8

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R2M8 — Primera peça testable amb POO i dependències controlades |
| Què he fet | He mogut la regla de negoci que avalua l'estat d'una reserva a una **Classe POO** pura (`App\ReglaEstatReserva`), lliure d'HTML i de variables globals. He configurat l'autoload de `Composer` (PSR-4) per carregar-la automàticament. Finalment, he verificat la classe de manera aïllada amb una **Prova Unitària** (PHPUnit) de 3 assercions. |
| Com provar-ho | La lògica aïllada es prova des de la terminal executant PHPUnit. La no regressió web es prova navegant a `http://localhost:8115/reserva.php` i fent una reserva de manera habitual per veure que res s'ha trencat. |
| Evidències i fitxers a revisar | Classe a `src/ReglaEstatReserva.php`, Autoload a `composer.json` i `src/bootstrap.php`, Test a `tests/ReglaEstatReservaTest.php`, [AI log actual](docs/ai-log.md), i [Log execució PHPUnit](evidence/r2m8/verificacio.txt). |

## Com executar-lo

```bash
docker compose up -d
```

| Servei | Funció | Accés |
|---|---|---|
| **web** | Apache executa PHP i servix la web | http://localhost:8115/ |
| **db** | Base de dades MySQL | Interna (xarxa Docker) |

## Instruccions del Checkpoint de Tests (POO)

S'ha implementat un test unitari utilitzant **PHPUnit** per comprovar la robustesa de la classe aïllada sense necessitat de llançar peticions HTTP.

**Execució del test:**
Pots llançar la prova directament a l'interior del contenidor de Docker on resideix la dependència de Composer:
```bash
docker exec microreptes-a-carlos-svg510-web-1 ./vendor/bin/phpunit tests/ReglaEstatReservaTest.php
```

**Comprovacions realitzades pel test unitari:**
1. Servei d'Alta Prioritat sense fitxer adjunt (Retorna estat: Pendent).
2. Servei d'Alta Prioritat amb fitxer adjunt (Retorna estat: Confirmat).
3. Servei Normal (Retorna estat: Confirmat).

Tota la sortida es troba guardada a `evidence/r2m8/verificacio.txt`.

## Decisions tècniques i traçabilitat

- **Separació de Lògica Pura (POO):** La classe `ReglaEstatReserva` rep dades estrictament pels seus paràmetres tipats (`string`) i retorna un `string`. No depèn en absolut de `$_POST` ni de l'entorn web, la qual cosa permet testejar-la per complet de forma unitària. - **Autoload PSR-4:** L'ús de Composer (`require_once 'vendor/autoload.php'`) elimina la necessitat de fer `require` de cada classe. L'espai de noms `App\` es mapeja automàticament a la carpeta arrel per trobar `App\ReglaEstatReserva`. - **No regressió verificada:** El controlador web de reserves instància la nova classe amb `$regla = new \App\ReglaEstatReserva();`, evitant trencar l'aplicació per a l'usuari final.
- **Refactorització (Correcció R2M7):** S'ha aprofitat este microrepte per corregir l'script `tests/flux-r2.php`, substituint l'ús de la contrasenya literal per la variable d'entorn corresponent.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. L'històric acumulat de consultes anteriors es manté a `docs/ai-log-history.md`.

## Pròxim pas

De cara a la pròxima iteració (R3 - Arquitectura), el pas natural serà reorganitzar tot el codi procedural restant (per exemple, `auth.php`) cap a classes Controladores i Models, implementant un sistema formal d'Enrutament (Router) per aconseguir un patró MVC complet.