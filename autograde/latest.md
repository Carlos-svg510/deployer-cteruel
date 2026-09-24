# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r1-s02-entorn-executable`
- Commit avaluat: `9121e5cd72ac80d354d0c50c4cd5bbc0e57944d4`
- Motor: `openai`
- Nota provisional: **6.75/10**
- Confiança: **0.68**
- Requereix revisió docent: **Sí**

## Feedback

La proposta documenta prou bé l'entorn i el producte, però la correcció queda limitada perquè el resum no aporta els fitxers de codi, compose, tests ni evidències d'execució. Cal revisar docentment que Docker arranca, que `/` i `serveis.php` són servits per PHP i que l'AI log correspon realment a R1M2.

## Proposta d’ampliació del repte (pendent de validació docent)

Proposta: **0.25/1**. No suma a la nota del microrepte.

Hi ha una declaració específica d'una segona ruta (`serveis.php`), navegació coherent i preparació per a R2, però no hi ha fitxers referenciats ni proves concretes de les dues rutes en execució. La candidatura és parcial i requereix verificació docent del nucli abans de valorar el 9→10.

- docs/r1-ampliacio.md declara la ruta pròpia `serveis.php` i la navegació entre landing i serveis.
- README.md indica que la segona ruta és funcional i que es pot navegar des de la landing.
- La declaració vincula la millora amb el producte de biomecànica i amb el flux de reserves de R2.

- Comprovar docentment que `serveis.php` existeix i és servit pel backend, no obert com a fitxer estàtic.
- Verificar la navegació entre `http://localhost:8115/` i la ruta de serveis amb Docker arrencat.
- Confirmar que ambdues pàgines comparteixen CSS i que el contingut és específic del producte.
- Confirmar el nucli funcional i la traça d'IA abans d'assignar qualsevol ampliació 9→10.


## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 2.7/3.5 | El README descriu Docker, Apache/PHP/MySQL, phpMyAdmin i una landing amb hora generada en PHP, però no hi ha fitxers de codi o compose disponibles en l'evidència resumida per verificar-ho directament. |
| verification | 1/2 | Hi ha passos, URL, ports i una comprovació manual al README, però no consta captura, log, resultat HTTP ni test reproduïble dins d'una evidència activa. |
| traceability | 0.55/1 | El commit i les decisions tècniques estan identificats i es vinculen amb R1M2, però no apareix un registre específic d'incidències o microtasques del microrepte. |
| documentation | 1.25/1.5 | El README identifica R1M2 i documenta arrencada, parada, serveis, ports, URL, verificació i pas a R2; falta una evidència tècnica activa millor enllaçada i verificable. |
| ai_usage | 0.15/0.5 | El README declara ús d'IA per a CSS i consultes de Docker, però el resum de l'AI log no mostra una entrada específica de R1M2 que documente aquestes consultes i verificacions. |
| code_quality | 1.1/1.5 | La proposta descrita és simple, coherent amb el producte de reserves i explica el stack, però l'absència del codi font en les evidències impedeix confirmar l'adaptació i l'explicabilitat real. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA1 | 6.75/10 | RA1.b, RA1.c, RA1.d, RA1.e, RA1.f, RA1.g | La documentació disponible presenta una base Docker amb PHP/Apache, serveis de BBDD, landing adaptada, verificació manual i tancament cap a R2. La nota queda limitada perquè no es poden verificar directament el compose, el backend, la landing en execució ni proves o evidències capturades. |

## Punts forts

- README arrel clarament identificat amb el microrepte R1M2.
- Descriu una arquitectura PHP/Apache/MySQL amb phpMyAdmin, ports i ordres d'arrencada i parada.
- La landing i la segona ruta es presenten com a contingut adaptat al sistema de reserves de biomecànica ciclista.
- Inclou una decisió tècnica inicial i un primer pas concret cap a R2.

## Millores recomanades

- No hi ha fitxers de source, compose, tests ni evidències actives mostrats en el resum, així que el funcionament real no es pot confirmar.
- La verificació és principalment declarativa: no consta captura, log, resposta HTTP o resultat de prova guardat.
- No es veu un registre específic d'incidències o microtasques de R1M2.
- L'AI log disponible mostra contingut de R1M1 i no una entrada clara de R1M2, tot i que el README declara ús d'IA en aquest microrepte.

## Bloquejos detectats

- Falta evidència directa dels fitxers de backend, Docker Compose i landing en execució.
- No consta una prova activa guardada de l'arrencada i de les rutes.
- La declaració d'ús d'IA de R1M2 no queda reflectida clarament en l'AI log resumit.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
