## Centre de Biomecànica Ciclista — R1M1

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.
La primera acció útil prevista serà sol·licitar un servei per a una franja horària.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R1M1 — Model client/servidor i decisió tècnica inicial |
| Què he fet | He explicat el flux del producte, comparat PHP base, Laravel i Node.js i proposat una base inicial per a R1M2. |
| Com provar-ho | Llegir la fitxa i contrastar el flux i les decisions amb les preguntes de verificació d'este README. |
| Evidències principals | [Fitxa del producte](docs/fitxa-r1s0-mapa-producte.md), [Fitxa d'exploració](docs/r1m1.md) i [registre d'ús d'IA](docs/ai-log.md). |

## Model client/servidor del producte

El navegador (client) mostrarà els serveis disponibles amb HTML i CSS i enviarà peticions HTTP.
El servidor web rebrà les peticions i PHP executarà la lògica del backend.
El servidor retornarà HTML amb el resultat; el navegador no executarà PHP.

Quan implementem les reserves, el backend haurà de validar la franja sol·licitada.
No bastarà amb validar-la al navegador, perquè eixa comprovació es pot evitar.
La base de dades es consultarà des del backend, no directament des del client per evitar solapaments d'hores.

## Com executar-lo

Esta entrega és documental: encara no inclou una aplicació per arrancar.
Obri [docs/r1m1.md](docs/r1m1.md) en GitHub o en un editor de Markdown.

## Com verificar-lo

1. Localitza en la fitxa què fa el navegador, què fa el servidor web i què executa PHP.
2. Seguix l'exemple de petició de reserva: entrada, processament i resposta prevista.
3. Revisa la comparació de tecnologies, l'alternativa descartada i les fonts consultades.
4. Comprova que la decisió separa la base de R1M2 del framework ajornat a R3.

Resultat esperat: poder explicar el flux sense confondre PHP amb el navegador o amb la base de dades.
La defensa oral amb el professorat està pendent.

## Decisions tècniques

- Decisió: començar R1M2 amb PHP base i Apache en Docker.
- Motiu: entendre una petició i una resposta abans d'introduir un framework complet.
- Alternativa descartada ara: Laravel i Node.js, perquè implicaria canviar la base del curs i afegir complexitat innecessària el primer dia.
- Ajornat: valorar Laravel en R3, quan el projecte de reserves necessite més estructura.
- Dubte pendent: com evitarem dues reserves simultànies del mateix especialista a la mateixa hora?

## Registre d'ús d'IA

He usat IA per aclarir teòricament la diferència entre el processament al client i al servidor en aplicacions web.
En [docs/ai-log.md](docs/ai-log.md) he registrat la pregunta literal, què he acceptat i com ho he contrastat.

## Pròxim pas

En R1M2 muntaré l'entorn amb Docker i comprovaré una primera landing servida amb PHP.
