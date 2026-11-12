# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r3-s01-arrencada-nou-projecte`
- Commit avaluat: `96b2548e03359e3d40a5b95f03c2941fc45e8d98`
- Motor: `openai`
- Nota provisional: **7.05/10**
- Suma de dimensions: **7.05/10**
- Límit aplicat: **8/10**
- Confiança: **0.72**
- Requereix revisió docent: **Sí**

## Feedback

La documentació i la traçabilitat de R3M1 són bones, i descriuen un Laravel amb Sail, ruta inicial, comparativa, esquema R2→R3 i dos casos d’ús. La valoració és provisional perquè el payload no permet inspeccionar els fitxers actuals de `r3/`; cal revisió docent per confirmar `r3/compose.yaml`, `r3/.env.example`, la ruta `/recorregut` i l’arrencada real. També convé aclarir la diferència entre el port 80 indicat i el `8115:80` del compose visible a l’arrel.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 3.5/5 | Hi ha evidència textual d’un projecte Laravel, Docker Sail i la ruta `/recorregut`, però el payload no inclou els fitxers actuals de `r3/routes`, controlador, servei ni vista per verificar-ne l’arrencada real. |
| verification | 0.5/1 | `evidence/r3m1/verificacio.txt` descriu una prova manual reproduïble i un resultat observat, però no aporta log d’execució ni permet contrastar el codi de la ruta en la recollida actual. |
| traceability | 0.45/0.5 | La seqüència de commits R3M1 inclou documentació, pujada del projecte, evidència i integració, amb dates i missatges prou descriptius. |
| documentation | 0.9/1 | `README.md` documenta Laravel davant Node/Express, l’abans/després respecte de R2, dos casos d’ús, el cas server-rendered i les instruccions bàsiques; queda pendent inspeccionar directament el `.env.example` i la configuració Laravel. |
| ai_usage | 0.5/0.5 | `docs/ai-log.md` registra la consulta R3M1, l’ajuda rebuda, les decisions acceptades i la comprovació de la ruta. |
| code_quality | 1.2/2 | La documentació descriu una separació Ruta-Controlador-Servei-Vista i un abast inicial acotat, però el codi actiu de Laravel no està inclòs en els fragments inspeccionables; el `docker-compose.yml` visible correspon al projecte PHP anterior i no permet confirmar la configuració efectiva de R3. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA5 | 7.05/10 | RA5.a, RA5.b, RA5.c, RA5.d, RA5.e | La proposta documenta l’elecció i l’arrencada d’un framework, l’entorn Docker, la ruta inicial, la comparativa, l’esquema R2-R3, els casos d’ús i l’ús d’IA. La nota queda limitada per la manca d’inspecció directa dels fitxers actuals de `r3/` en el payload. |

## Punts forts

- README.md identifica clarament el microrepte R3M1 i enllaça l’evidència específica.
- La comparativa Laravel davant Node/Express aporta avantatges concrets de convencions MVC, ORM i autenticació.
- L’abast està ben delimitat: es prepara l’arquitectura inicial i es deixa la persistència per a R3M2.
- Hi ha registre d’IA específic i una verificació manual de la ruta inicial.

## Millores recomanades

- Els fitxers actius de Laravel sota `r3/` apareixen en l’historial, però no en els fragments inspeccionables del commit final.
- La prova declara Sail al port 80, mentre que el projecte Docker visible al repositori arrel exposa el port 8115; cal confirmar quina configuració és la correcta per a R3.
- No hi ha un log d’execució de Docker o una prova automatitzada del healthcheck.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — README.md, apartat `Com executar-lo`:** Les instruccions indiquen copiar `.env.example` a `.env`, però no mostren l’ordre concreta ni una comprovació de `docker compose ps` o dels logs si l’arrencada falla. Afegir les ordres completes de preparació i una comprovació observable, per exemple copiar l’entorn, arrencar el servei i consultar la ruta amb el port definit per `r3/`.
- **Prioritat mitjana — README.md, taula `Evidències i fitxers a revisar`:** La referència a `.env.example` no inclou el path `r3/.env.example`, i pot confondre’l amb el `.env.example` de l’arrel que consta com a present però no inspeccionat. Enllaçar explícitament `r3/.env.example`, `r3/compose.yaml` i els fitxers de la ruta inicial perquè la documentació siga traçable amb l’estructura real.

## Bloquejos detectats

- El codi actual de Laravel sota `r3/` no ha estat inclòs en la recollida inspeccionable.
- La configuració Docker visible directament correspon al projecte PHP anterior i no confirma l’entorn Laravel descrit al README.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
