# Proposta personalitzada per al Repte 3

Esta proposta orienta la reconstrucció del sistema de reserves del centre ciclista en un framework. Es recomana migrar el nucli funcional i afegir profunditat a l'estat de la reserva, no copiar totes les pàgines PHP.

## Punt de partida i abast

El projecte ja valida adjunts, calcula l'estat, guarda reserves i mostra l'historial de l'usuari. Estes peces permeten construir dos fluxos relacionats i prou complets.

## R3M1 · Casos d'ús seleccionats

1. **Crear una reserva d'un servici ciclista**.
2. **Gestionar el cicle de la reserva**: confirmar-la o cancel·lar-la.

En R3M1 es deixa el projecte arrancable i s'identifica on quedaran catàleg, regla, controlador, persistència i vista.

## R3M2 · Model persistent mínim

- `Usuari` té moltes `Reserva`.
- `Servei` té moltes `Reserva` i conté les dades del catàleg.
- `Reserva` conserva franja o data, estat, observacions i ruta de l'adjunt si continua sent necessari.
- Seeder amb dos usuaris, servicis i reserves en estats diferents.

### Per tindre R3M2 complet

- Assegura primer que el codi font de Laravel d'R3 està versionat i disponible en una còpia neta; la documentació no substituïx una carpeta `r3/` absent o ignorada.
- Crea personalment les migracions i models Eloquent mínims de `Usuari`, `Servei` i `Reserva`, amb les relacions necessàries per als dos fluxos.
- Decideix si l'adjunt és realment necessari en R3M2; si no alimenta la primera lectura, deixa'l fora del model mínim.
- Prepara seeders amb dos usuaris, diversos servicis i reserves en estats diferents.
- Fes una lectura Eloquent real per mostrar un catàleg de servicis o un llistat de reserves; no uses dades fixes al controlador o Blade.
- Verifica en una BBDD de prova buida la reconstrucció, la càrrega i la lectura, i registra les ordres i el resultat a `docs/r3m2.md`, `evidence/r3m2/` i `docs/ai-log.md`.

**Criteri de finalització:** el projecte clonat pot executar les migracions i seeders i mostrar dades relacionades de servicis/reserves. Encara no cal construir el formulari complet, la cancel·lació, els permisos ni una API.

## R3M3 · Primer flux: crear una reserva

El recorregut ha d'incloure catàleg real, formulari, validació de camps i fitxer, regla d'estat, alta associada a l'usuari, redirecció i historial actualitzat.

**Profunditat esperada:** el catàleg no pot estar duplicat entre formulari i regla. Si es guarda un fitxer i falla la BBDD, no pot quedar orfe. Cal provar alta correcta i fitxer o servici invàlid sense persistència parcial.

### Orientació individual per continuar

- **Abans d'ampliar:** tanca R3M2 amb una prova que carregue els seeders i comprove dades de servei i reserva en `/historial-demo`; guarda també l'eixida real de migració, càrrega i prova.
- **Flux recomanat per a R3M3:** implementa **crear una reserva** sobre els models `Servei` i `Reserva` ja existents. Reutilitza el catàleg Eloquent i torna a l'historial després de guardar perquè el resultat es veja des de la BBDD.
- **Comprovacions prioritàries:** servei existent, dades obligatòries, usuari associat i absència de persistència parcial. Incorpora l'adjunt només després que el flux sense fitxer estiga tancat.
- **Ampliació de consolidació:** afegix filtres d'historial per servei i estat i compara la consulta amb i sense càrrega anticipada per explicar el problema N+1. Si uses fitxers, prova també la neteja davant d'un error de BBDD.
- **No amplíes encara:** confirmació, cancel·lació i control d'ocupació complet corresponen a R3M4.

## R3M4 · Recomanació: corregir i eliminar una reserva pendent

Continua amb `Reserva`, el recurs creat en R3M3. Afig un formulari d'edició i un `PATCH` per corregir el servici, la data/franja o les observacions d'una reserva pendent. El servici ha d'existir i qualsevol regla de disponibilitat s'ha de tornar a comprovar.

- **Abans de començar:** decidix si `nom_ciclista` s'ha de persistir o s'ha de retirar del formulari; ara es valida però no forma part de la fila creada.
- **Eliminació real:** `DELETE` pot esborrar una reserva introduïda per error només mentre estiga pendent. Cancel·lar una reserva és un canvi d'estat amb `PATCH`, no el `DELETE` que demana el microrepte.
- **Component de vista:** reutilitza un resum o targeta de reserva en l'historial i en el detall/formulari d'edició.
- **Comprovacions:** edició correcta, servici o dades invàlides sense canvis, eliminació permesa i denegada, `404`, CSRF i regressió de la creació d'R3M3.

## R3M5 · Acció protegida

- Login i logout del framework.
- El client consulta i cancel·la només les seues reserves.
- El personal pot confirmar, però un altre client no.
- Provar sense autenticar, propietari, personal i usuari alié.

## R3M6 · Proves mínimes

- Reserva correcta amb servici existent.
- Error de validació o adjunt sense fila ni fitxer orfe.
- Historial filtrat per propietari.
- Confirmació i cancel·lació correctes.
- Transició invàlida denegada.
- Acció aliena prohibida.
- BBDD i dades inicials reconstruïbles.

## Límit del repte

No cal pagament, notificacions ni calendari extern. La profunditat està en la coherència entre catàleg, fitxer, reserva, estat i permisos.
