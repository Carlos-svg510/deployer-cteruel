# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s02-processament-reintent-conservacio-dades`
- Commit avaluat: `109e9bf75ee257a04359e2c7ec83a26e8f35f02b`
- Motor: `openai`
- Nota provisional: **8.1/10**
- Suma de dimensions: **8.1/10**
- Confiança: **0.78**
- Requereix revisió docent: **Sí**

## Feedback

**Valoració provisional: 8,1/10.** El nucli funcional de R2M2 està ben resolt: hi ha validació en servidor, reintent amb nom i servei conservats, pujada de fitxer amb controls bàsics i confirmació final. La principal incidència d'entrega és que `README.md` encara descriu R2M4. Completa també la prova del reenviament corregit i deixa explícita la conservació del checkbox després d'un error.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 4.5/5 | src/reserva.php rep POST, valida en servidor, conserva nom i servei després d'errors, permet corregir el fitxer i mostra un resum correcte; no queda completament verificat en el fragment si el checkbox es conserva després del reintent. |
| verification | 0.8/1 | evidence/r2m2/verificacio.txt i les captures mostren errors de mida/format, dades conservades i confirmació; falta documentar explícitament el reenviament corregit pas a pas. |
| traceability | 0.5/0.5 | La història inclou commits R2M2 diferenciats d'implementació, verificació/documentació i correcció de pujada, amb fitxers localitzables com src/reserva.php i evidence/r2m2/verificacio.txt. |
| documentation | 0.4/1 | evidence/r2m2/verificacio.txt explica els casos d'error, conservació i èxit, però README.md identifica R2M4 i no enllaça ni descriu el microrepte R2M2 actual. |
| ai_usage | 0/0.5 | No s'ha aportat un registre d'IA específic de R2M2 en l'evidència activa; docs/ai-log.md només documenta R2M4 i l'històric no acredita el microrepte actiu. |
| code_quality | 0.9/1 | src/reserva.php diferencia recepció, validació, processament i confirmació, i src/regles.php separa la validació del fitxer; hi ha escapament en errors i dades mostrades, amb la reserva de verificar millor la conservació del checkbox. |
| file_handling | 1/1 | src/regles.php comprova error, mida màxima, extensió i MIME, genera un nom aleatori i mou el fitxer només després de validar el formulari; evidence/r2m2/verificacio.txt documenta casos rebutjat i acceptat. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA2 | 8.1/10 | RA2.a, RA2.b, RA2.c, RA2.d, RA2.e, RA2.f, RA2.g, RA2.h | El codi i les evidències actives acrediten recepció, validació de servidor, reintent amb dades conservades, processament, pujada bàsica de fitxer i confirmació. La documentació arrel està desactualitzada respecte de R2M2 i falta un registre d'IA actiu específic. |

## Punts forts

- El flux continua usant src/reserva.php, connectat amb la navegació del projecte, i no crea un formulari nou desconnectat.
- Les dades de nom i servei provenen de la petició i es conserven quan falla la pujada.
- La pujada inclou comprovació de mida, extensió, MIME real i nom aleatori abans de guardar.
- Les captures i evidence/r2m2/verificacio.txt mostren errors visibles i un resum de confirmació.

## Millores recomanades

- README.md presenta R2M4 com a microrepte actual i no orienta la correcció de R2M2.
- No queda acreditat en el codi inspeccionat que el checkbox es reompliga després de tots els reintents amb error.
- No hi ha un registre d'IA específic de R2M2 en l'evidència activa.
- La prova escrita no descriu de manera completa el reenviament corregit després de l'error.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — README.md, secció «Microrepte actual»:** El README identifica R2M4 i enllaça evidence/r2m4, mentre que l'entrega activa és R2M2 i el codi/evidència rellevant és src/reserva.php i evidence/r2m2/. Actualitzar el README arrel perquè identifique R2M2, descriga l'error, el reintent i la confirmació, i enllace directament evidence/r2m2/verificacio.txt i els fitxers de codi.
- **Prioritat mitjana — src/reserva.php, variables $accepta_condicions i $_SESSION['esborrany_reserva']:** La sessió de dades conserva nom i servei, però no inclou el checkbox; el fragment inspeccionat tampoc mostra una assignació explícita de checked basada en la petició. Definir un valor booleà de checkbox a partir de $_POST i usar-lo en l'atribut checked quan es regenere el formulari després d'un error, comprovant-ho amb una prova manual.
- **Prioritat baixa — src/regles.php, línia de mkdir dins de processarFitxerAdjunt():** El directori de pujades es crea amb permisos 0777, una configuració més oberta del necessari per a l'emmagatzematge del fitxer. Usar permisos mínims assumibles per al directori i documentar la ubicació i els permisos esperats, sense canviar el flux funcional del microrepte.

## Bloquejos detectats

- README.md està desalineat amb el microrepte actiu: presenta R2M4, no R2M2.
- La conservació del checkbox i el reenviament corregit no estan completament demostrats en la documentació textual.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
