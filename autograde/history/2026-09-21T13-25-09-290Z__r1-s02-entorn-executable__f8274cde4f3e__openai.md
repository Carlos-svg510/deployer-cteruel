# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r1-s02-entorn-executable`
- Commit avaluat: `f8274cde4f3e382704c9a8a0bdc471ef1b4469c5`
- Motor: `openai`
- Nota provisional: **5.5/10**
- Confiança: **0.62**
- Requereix revisió docent: **Sí**

## Feedback

**Resultat provisional: 5,5/10.** El README presenta una proposta coherent per a R1M2, amb Docker, PHP, MySQL, phpMyAdmin, landing de producte i pas cap a R2. Tanmateix, les evidències disponibles no inclouen el compose, el codi font, captures, logs ni proves vinculades a R1M2. Cal aportar o revisar aquests fitxers per confirmar que el sistema arranca i que les rutes són realment servides pel backend. També falta un registre d'IA específic del microrepte.

## Proposta d’ampliació del repte (pendent de validació docent)

Proposta: **0/1**. No suma a la nota del microrepte.

Proposta d’ampliació bloquejada: Una proposta positiva necessita nucli verificable i evidències. Proposta original: {"proposed_score":0.25,"core_ready":false,"reason":"La declaració descriu una segona ruta pròpia i navegació, però no hi ha fitxers referenciats ni proves funcionals que permeten verificar-la. A més, el nucli no queda plenament validat amb les evidències disponibles.","evidence":["docs/r1-ampliacio.md declara la ruta serveis.php, el menú de navegació i la preparació per a R2.","README.md documenta la URL de la landing i indica que es pot navegar a 'Els nostres serveis'."],"presentation_checks":["Comprovar executant el projecte que la landing i serveis.php responen des del backend.","Verificar la navegació entre les dues rutes i la coherència del CSS compartit.","Demanar una prova, captura o log amb les URLs concretes i el resultat observat.","Confirmar en defensa com es genera i serveix cada pàgina i quin flux de R2 prepara."]}. Cal revisió docent; no és una validació a zero.

- docs/r1-ampliacio.md declara la ruta serveis.php, el menú de navegació i la preparació per a R2.
- README.md documenta la URL de la landing i indica que es pot navegar a 'Els nostres serveis'.

- Comprovar executant el projecte que la landing i serveis.php responen des del backend.
- Verificar la navegació entre les dues rutes i la coherència del CSS compartit.
- Demanar una prova, captura o log amb les URLs concretes i el resultat observat.
- Confirmar en defensa com es genera i serveix cada pàgina i quin flux de R2 prepara.
- Confirmar els mínims del nucli i les evidències abans de valorar l’ampliació.


## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 6/10 | El README declara Docker amb Apache, PHP, MySQL, phpMyAdmin i una landing navegable, però no s'aporta el docker-compose ni el codi font necessari per verificar-ho. |
| verification | 4.5/10 | Hi ha passos manuals, URLs i una comprovació de l'hora generada per PHP, però no consten captures, logs, resultats d'arrencada ni una prova concreta de BBDD/phpMyAdmin. |
| traceability | 5.5/10 | El commit i el README permeten identificar l'entrega, però no hi ha issue, microtasques ni un registre específic de canvis i incidències de R1M2. |
| documentation | 7/10 | El README inclou microrepte, arrencada, parada, ports, URLs, decisions i pas cap a R2; falta una documentació específica R1M2 i la verificació no està enllaçada a evidències concretes. |
| ai_usage | 2/10 | El README afirma ús d'IA per a CSS i Docker, però el registre disponible només mostra una entrada de R1M1 i no una consulta o verificació específica de R1M2. |
| code_quality | 5.5/10 | La proposta descrita és simple i adaptada al centre de biomecànica, però no es pot revisar el codi PHP, CSS ni la configuració perquè no apareixen fitxers font en les evidències proporcionades. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA1 | 5.5/10 | RA1.b, RA1.c, RA1.d, RA1.e, RA1.f, RA1.g | El README documenta una base tècnica i una landing relacionada amb el producte, però falten evidències directes del codi, de l'arrencada real, de les proves i del tancament traçable del microrepte actiu. |

## Punts forts

- El README identifica explícitament R1M2 i descriu una arquitectura amb web, PHP, MySQL i phpMyAdmin.
- La landing declarada està vinculada a un sistema de reserves per a un centre de biomecànica ciclista.
- S'indiquen ports, URLs, ordres d'arrencada i parada, i el següent pas cap a R2.
- La documentació d'ampliació descriu una segona ruta pròpia i una navegació coherent.

## Millores recomanades

- No es proporcionen el docker-compose.yml, els fitxers PHP/CSS ni cap prova executable del sistema.
- No hi ha fitxers d'evidència ni tests vinculats a R1M2.
- La documentació no inclou una prova reproduïble amb resultat observat, log o captura.
- L'AI log disponible no conté una entrada específica de R1M2 malgrat declarar ús d'IA en aquest microrepte.

## Bloquejos detectats

- No es pot verificar directament l'arrencada de Docker, PHP, MySQL o phpMyAdmin amb les evidències disponibles.
- No es pot verificar directament que la landing i serveis.php siguen servits pel backend.
- Falten evidències actives vinculades a R1M2 en evidence/ i tests/.
- Cal revisar la correspondència entre les afirmacions del README i els fitxers reals del commit.
- Proposta d’ampliació bloquejada: Una proposta positiva necessita nucli verificable i evidències.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
