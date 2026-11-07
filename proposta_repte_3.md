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

## R3M3 · Primer flux: crear una reserva

El recorregut ha d'incloure catàleg real, formulari, validació de camps i fitxer, regla d'estat, alta associada a l'usuari, redirecció i historial actualitzat.

**Profunditat esperada:** el catàleg no pot estar duplicat entre formulari i regla. Si es guarda un fitxer i falla la BBDD, no pot quedar orfe. Cal provar alta correcta i fitxer o servici invàlid sense persistència parcial.

## R3M4 · Segon flux: confirmar o cancel·lar

Una reserva pendent pot ser confirmada pel personal o cancel·lada pel seu propietari. El canvi queda persistent i visible en l'historial.

**Profunditat esperada:** transicions permeses i prohibides, per exemple no confirmar una cancel·lada ni cancel·lar una completada. Si una franja queda ocupada en confirmar, la BBDD ha d'impedir la incoherència. També cal regressió de l'alta.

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
