# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r3-s01-arrencada-nou-projecte`
- Commit avaluat: `97ea205489355eaece6f5aa498a3bef2bfa67753`
- Motor: `openai`
- Nota provisional: **3.5/10**
- Suma de dimensions: **3.5/10**
- Límit aplicat: **5/10**
- Confiança: **0.68**
- Requereix revisió docent: **Sí**

## Feedback

La proposta documental de R3M1 és clara, però no concorda amb el repositori inspeccionable: el README parla de Laravel en `r3/` i de `evidence/r3m1/verificacio.txt`, mentre que el manifest mostra PHP/Apache en `src/` i no recull eixes peces. Es reconeix la base Docker i l'entrada `src/index.php`, però cal revisió docent per confirmar si hi ha fitxers no recollits o si s'ha lliurat accidentalment l'estat anterior. Cal afegir la implementació real del framework, una prova reproduïble d'arrencada, el registre d'IA de R3M1 i evidències coherents amb el README.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 1.5/5 | docker-compose.yml defineix un servei PHP/Apache i src/index.php és una entrada web existent, però no s'ha verificat el projecte Laravel declarat ni la ruta /recorregut, que el README situa en fitxers absents del manifest. |
| verification | 0/1 | README.md descriu una comprovació, però no s'ha aportat evidence/r3m1/verificacio.txt ni cap prova activa executable o log d'arrencada; el path és referenciat però no figura entre els fitxers recollits. |
| traceability | 0.25/0.5 | Hi ha un commit actiu descriptiu, docs(r3m1), però només modifica README.md i no mostra una seqüència d'inici, implementació i verificació ni temps aproximat específic de R3M1. |
| documentation | 0.5/1 | README.md inclou comparativa, esquema R2/R3, dos casos d'ús i instruccions, però la documentació contradic el repositori inspeccionable: referencia r3/, Laravel Sail, .env.example i evidence/r3m1/verificacio.txt que no s'han pogut inspeccionar; tampoc explicita clarament quin cas prové de R2. |
| ai_usage | 0/0.5 | No hi ha un registre d'IA específic de R3M1 verificable. docs/ai-log.md només mostra una entrada de R2M9 i evidence_summary.ai_log és null. |
| code_quality | 1.25/2 | El codi PHP inspeccionable mostra una certa separació en classes com ReservaService, ReservaRepository i CatalegServeis, i usa validació i configuració d'exemple. Tanmateix, correspon a l'aplicació PHP anterior i no acredita la base de framework ni l'abast inicial declarat per a R3M1. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA5 | 3.5/10 | RA5.a, RA5.b, RA5.c, RA5.d, RA5.e | Hi ha una proposta documental de stack, configuració i casos d'ús en README.md, però el projecte i la ruta de framework declarats no concorden amb els fitxers inspeccionables i falta una verificació activa de R3M1. |

## Punts forts

- README.md identifica el microrepte R3M1 i dona instruccions generals d'execució.
- docker-compose.yml i src/index.php aporten una base PHP/Apache amb una entrada web real.
- El README delimita que les migracions i la persistència de Laravel quedarien per a R3M2, sense exigir-les ara.
- El codi inspeccionable inclou separació parcial entre serveis, repositori i accés a dades.

## Millores recomanades

- El README declara Laravel/Sail i una carpeta r3/, però el manifest no conté eixa estructura; la documentació i el codi lliurat són contradictoris.
- No s'ha pogut verificar evidence/r3m1/verificacio.txt, una prova executable o un log de resposta de la ruta inicial activa.
- .env.example consta com a present però no inspeccionat; a més, docker-compose.yml depén de variables d'entorn i no s'ha pogut confirmar la configuració efectiva.
- docs/ai-log.md no conté una entrada del microrepte actual.
- Només hi ha un commit actiu de documentació i no un registre de progrés i tancament funcional de R3M1.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — src/reserva.php:** El mateix fitxer conté control d'accés, lectura i validació de POST, orquestració del servei i una plantilla HTML extensa. Mantindre el controlador limitat a rebre la petició i delegar la preparació de dades a un servei o view model, separant la vista en un fitxer de plantilla.
- **Prioritat mitjana — src/clase/Database.php:** El missatge d'error de connexió concatena i exposa `$e->getMessage()`, que pot revelar detalls interns de la base de dades a l'usuari. Registrar l'excepció en un log del servidor i retornar un missatge neutre a la capa web, especialment fora de desenvolupament.
- **Prioritat baixa — src/clase/ReservaService.php:** `processar()` concentra validació, tractament de fitxers, càlcul d'estat, persistència i compensació d'errors. Extreure la validació de l'entrada i el tractament del fitxer a serveis menuts amb responsabilitats clares, mantenint `processar()` com a orquestrador.

## Bloquejos detectats

- La implementació declarada com a Laravel/Sail no apareix en el manifest inspeccionable.
- Falta una evidència activa i verificable d'arrencada de R3M1.
- La configuració .env.example està present però no inspeccionada.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
