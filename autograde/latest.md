# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r3-s04-segon-cas-us-ampliacio-funcional`
- Commit avaluat: `19f161904852f8c06f3d728cfd841288f9a3a076`
- Motor: `openai`
- Nota provisional: **8.4/10**
- Suma de dimensions: **8.4/10**
- Confiança: **0.88**
- Requereix revisió docent: **Sí**

## Feedback

**Resultat provisional: 8,4/10.** El nucli d'R3M4 està àmpliament implementat i verificat: component Blade reutilitzat, PATCH, DELETE, validació, CSRF, BBDD real, 404, regles de denegació i proves Feature. La principal incidència és que `reserva.blade.php` usa `route('reserva.store')`, però la ruta no està nomenada en `web.php`, fet que pot trencar el primer formulari. També cal actualitzar el README perquè descriga R3M4 i afegir proves del GET inicial i del CSRF absent.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 4.2/5 | Les rutes PATCH i DELETE, la validació, el CSRF en formularis, la BBDD Eloquent, el 404 amb Route Model Binding i les regles de propietari/estat estan verificats a r3/routes/web.php, r3/app/Http/Controllers/ReservaController.php, ReservaPolicy.php i les vistes. Es detecta una incidència real de regressió: r3/resources/views/reserva.blade.php usa route('reserva.store'), però la ruta POST /reserva de web.php no té eixe nom. |
| verification | 0.8/1 | ReservaMantenimentTest.php cobreix component, PATCH correcte i invàlid, DELETE correcte i denegat, 404 i persistència; ReservaTest.php cobreix la creació i la validació d'R3M3. No hi ha una prova específica del renderitzat GET /reserva ni una prova explícita de rebuig per CSRF. |
| traceability | 0.5/0.5 | Els commits actius separen implementació, proves i documentació: feat(r3m4), test(r3m4) i docs(r3m4), amb dates i fitxers coherents. |
| documentation | 0.6/1 | evidence/r3m4/verificacio.txt documenta component, PATCH, DELETE, 404, regressió i execució de proves. Tanmateix, el README.md actual identifica R3M5 i enllaça evidències r3m5, no la documentació activa d'R3M4. |
| ai_usage | 0.5/0.5 | docs/ai-log.md registra l'ús d'IA específic d'R3M4, la consulta, l'ajuda incorporada, les decisions pròpies i la verificació. |
| code_quality | 1.8/2 | El component estat-badge.blade.php rep @props(['estat']) i s'usa a historial-demo.blade.php i reserva-editar.blade.php. Hi ha separació entre rutes, controlador, model i policy; no cal transacció perquè cada operació modifica una única fila. La incidència del nom de ruta i la manca de prova del GET inicial impedeixen la puntuació màxima. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA8 | 8.4/10 | RA8.f, RA8.g | La solució mostra manteniment persistent d'un recurs amb component Blade reutilitzable, validació, protecció de peticions insegures, proves funcionals i control d'errors. Queda pendent corregir la ruta anomenada del formulari inicial i alinear el README amb l'entrega R3M4. |

## Punts forts

- Component Blade amb entrada explícita i dos usos reals verificables.
- Actualització PATCH i eliminació DELETE amb canvis reals en BBDD.
- Validació de servidor, CSRF als formularis, autorització per propietari i regla que impedeix eliminar reserves confirmades.
- Proves Feature amb comprovacions de persistència, errors, 403, 404 i regressió.

## Millores recomanades

- r3/resources/views/reserva.blade.php referencia route('reserva.store'), però r3/routes/web.php només declara POST /reserva sense assignar-li eixe nom; això pot trencar el formulari del primer flux.
- README.md descriu R3M5 i no enllaça directament les evidències r3m4 de l'entrega activa.
- No es veu una prova específica del GET /reserva renderitzant el formulari ni una prova explícita de token CSRF absent.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — r3/resources/views/reserva.blade.php i r3/routes/web.php:** El formulari usa route('reserva.store'), però la ruta POST /reserva no té name('reserva.store'). Afegir ->name('reserva.store') a la ruta POST o substituir l'action per una ruta existent, i afegir un test que faça GET /reserva i comprove resposta 200 i renderitzat del formulari.
- **Prioritat mitjana — r3/tests/Feature/ReservaMantenimentTest.php:** Les proves cobreixen les operacions de manteniment, però no comproven explícitament el rebuig d'una petició insegura sense CSRF ni el renderitzat inicial del formulari de creació. Afegir casos de prova reproduïbles per al GET /reserva i per a una petició POST/PATCH sense token CSRF, verificant el codi de resposta i que la BBDD no canvia.
- **Prioritat mitjana — README.md:** La fitxa de l'arrel identifica R3M5 i enllaça evidence/r3m5, mentre que la correcció activa és R3M4 i les evidències rellevants són a evidence/r3m4/. Actualitzar la taula del README al microrepte R3M4 i enllaçar evidence/r3m4/verificacio.txt, els tests i el component.

## Bloquejos detectats

- Incidència funcional potencial en el primer formulari: route('reserva.store') no està definida a r3/routes/web.php.
- El README de l'arrel correspon a R3M5, no al microrepte actiu R3M4.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
