# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r3-s05-autenticacio-autoritzacio-middleware`
- Commit avaluat: `d50930c3d4f2d3cdaff03ad83c9c858dfa6cfe53`
- Motor: `openai`
- Nota provisional: **8.15/10**
- Suma de dimensions: **8.15/10**
- Confiança: **0.86**
- Requereix revisió docent: **Sí**

## Feedback

La solució implementa correctament el nucli d'R3M5: autenticació Laravel, middleware en servidor, autorització per propietari amb 403, logout i proves Feature dels casos obligatoris. La nota provisional és **8,15/10**. Abans de tancar-la, revisa el possible error de nomenclatura entre `route('reserva.store')` i `r3/routes/web.php`, confirma el seeder dels usuaris demo i incorpora l'entrada específica d'R3M5 al `docs/ai-log.md`.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 4.25/5 | Es verifica Auth::attempt/logout, middleware auth en r3/routes/web.php i ReservaPolicy amb Gate::authorize en ReservaController; no obstant això, el formulari r3/resources/views/reserva.blade.php usa route('reserva.store') i en el fragment de r3/routes/web.php la ruta POST /reserva no té eixe nom, fet que pot trencar l'acció des de la vista. |
| verification | 1/1 | r3/tests/Feature/AuthAutoritzacioTest.php cobreix convidat, login correcte i incorrecte, usuari autoritzat, usuari denegat amb 403, integritat de la BBDD i logout amb nou bloqueig; evidence/r3m5/verificacio.txt documenta també la reproducció manual. |
| traceability | 0.5/0.5 | Hi ha una seqüència útil de quatre commits actius amb fases feat, test i docs entre els commits 3ccf7ba, 4601f13, e34b0d3 i 19f1619; també consta una durada aproximada de 63 minuts. |
| documentation | 0.9/1 | README.md i evidence/r3m5/verificacio.txt indiquen rutes, credencials demo, casos autoritzat/denegat, logout i ordres de prova; el seeder que hauria de crear els usuaris demo consta al manifest però no ha sigut inclòs per inspecció directa. |
| ai_usage | 0/0.5 | README.md declara un AI log, però docs/ai-log.md només mostra una entrada de R3M4 i no una entrada específica de R3M5; docs/ai-log-history.md és només històric i no acredita el microrepte actiu. |
| code_quality | 1.5/2 | La protecció real està en servidor i segueix convencions Laravel: middleware auth, Auth::attempt, policies, Gate::authorize, CSRF i regeneració/invalidació de sessió. Es descompta per la possible inconsistència del nom route('reserva.store') i perquè la comprovació d'usuaris seed no és inspeccionable en els fragments aportats. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA5 | 8.15/10 | RA5.f, RA5.g, RA5.h | El repositori demostra autenticació amb guard de sessió Laravel, protecció de rutes i autorització per propietari amb resposta 403, amb proves Feature executables i documentació de casos. Queda pendent revisar el seeder dels usuaris demo i corregir o confirmar el nom de la ruta reserva.store. |

## Punts forts

- La decisió d'autorització es comprova en servidor amb ReservaPolicy i Gate::authorize, no només amb @can en la vista.
- AuthAutoritzacioTest.php cobreix els quatre fluxos essencials: convidat, autoritzat, denegat i logout.
- Les credencials demo són genèriques i les contrasenyes de les factories es processen amb Hash::make o el cast hashed de Laravel.
- La traçabilitat separa implementació, proves i documentació en commits identificables.

## Millores recomanades

- La vista r3/resources/views/reserva.blade.php invoca route('reserva.store'), però la ruta POST /reserva mostrada a r3/routes/web.php no declara eixe nom.
- docs/ai-log.md no conté una entrada específica de R3M5, encara que README.md indica que el registre actual està documentat.
- El seeder amb anna@exemple.com i pere@exemple.com consta al manifest però no està inclòs en l'evidència inspeccionable.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — r3/resources/views/reserva.blade.php i r3/routes/web.php:** La vista usa route('reserva.store'), mentre que el fragment de routes/web.php declara Route::post('/reserva', ...) sense ->name('reserva.store'). Afegir ->name('reserva.store') a la ruta POST o canviar la vista a una URL/nomenclatura existent i comprovar també GET /reserva amb una prova Feature.
- **Prioritat mitjana — docs/ai-log.md:** El fitxer inclòs només registra la consulta de R3M4, però README.md afirma que és el registre de l'ús d'IA de l'entrega actual R3M5. Afegir una entrada R3M5 amb la pregunta real, l'ajuda rebuda, les decisions acceptades o rebutjades i la verificació executada.
- **Prioritat baixa — r3/app/Http/Controllers/ReservaController.php:** El controlador concentra diverses operacions CRUD i comentaris molt extensos, cosa que dificulta separar la lectura de la petició, l'autorització i la lògica de domini. Mantindre les autoritzacions explícites però extraure la creació i actualització de dades a Form Requests o mètodes auxiliars curts quan el projecte continue creixent.

## Bloquejos detectats

- Cal confirmar docentment que el seeder crea realment anna@exemple.com i pere@exemple.com amb la contrasenya indicada.
- Cal comprovar en execució GET /reserva, perquè el nom route('reserva.store') no concorda amb la ruta mostrada.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
