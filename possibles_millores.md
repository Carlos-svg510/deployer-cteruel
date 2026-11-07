# Possibles millores del projecte

Les propostes següents partixen del flux de reserves que ja funciona. Són passos de refactorització; abans de cada pas convé fixar el comportament actual amb una prova o una comprovació manual reproduïble.

## Punts forts actuals

- La pujada del fitxer té una funció pròpia de validació.
- `ReglaEstatReserva` encapsula una part important del domini.
- Les reserves es guarden amb PDO i l'historial es filtra per l'usuari autenticat.

## Millores proposades

### 1. Mantindre un únic catàleg de servicis — Prioritat alta

Els codis, noms i dades dels servicis apareixen en més d'una estructura. Un únic array o una classe `CatalegServeis` podria resoldre la validació i la consulta d'informació.

**Bona pràctica:** una única font de veritat.
**Com comprovar-ho:** afegir temporalment un servici i verificar que formulari, validació i resum el reconeixen sense tocar diverses llistes.

### 2. Separar el cas d'ús «crear reserva» — Prioritat mitjana

`reserva.php` coordina autenticació, esborrany, fitxer, regles, SQL i vista. Es pot extraure primer una funció que reba les dades ja llegides i coordine validació, estat i persistència. Una classe `ReservaService` només és necessària si esta coordinació continua creixent.

**Bona pràctica:** separar controlador, domini i presentació.
**Com comprovar-ho:** el fitxer principal ha de quedar centrat en la petició i la resposta.

### 3. Crear `ReservaRepository` i compensar errors — Prioritat alta

El repositori podria concentrar l'alta i la lectura de reserves. Si el fitxer ja s'ha guardat i falla l'`INSERT`, el cas d'ús ha d'intentar eliminar-lo i registrar qualsevol incidència.

**Bona pràctica:** repositori de dades i operacions coherents entre fitxer i BBDD.
**Com comprovar-ho:** forçar una errada de BBDD i confirmar que no hi ha missatge d'èxit ni fitxer orfe.

### 4. Separar usuaris i tokens — Prioritat mitjana

La lectura d'usuaris i la gestió de credencials temporals poden quedar en peces diferents, com `UsuarioStore` i `TokenService`, evitant que el controlador conega el format dels fitxers JSON.

**Bona pràctica:** encapsulació i dependències substituïbles.
**Com comprovar-ho:** login correcte, logout real i reutilització del token anterior.

## Ordre recomanat

Comença pel catàleg únic. Després extrau el cas d'ús i, finalment, mou les consultes a un repositori amb la compensació del fitxer.
