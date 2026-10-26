# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s07-proves-depuracio-checkpoint`
- Commit avaluat: `d0335bda92eef766c00064c7cce39e8ab0330e59`
- Motor: `openai`
- Nota provisional: **8/10**
- Suma de dimensions: **8.8/10**
- Límit aplicat: **8/10**
- Confiança: **0.93**
- Requereix revisió docent: **Sí**

## Feedback

**Bona base:** hi ha una prova HTTP executable, amb assercions, `exit(1)`, URL configurable, token i evidència d'execució.\n\n**Pendent principal:** R2M7 exigix logout o invalidació real i reutilització de l'estat anterior. `tests/flux-r2.php` només altera el token amb `"_trencat"`, per això s'aplica el límit de 8. També cal usar `$demoPassword` en lloc de la contrasenya literal i alinear la documentació amb el comportament real. La revisió docent ha de confirmar l'execució de l'entorn i l'evidència declarada.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 4/5 | El script recorre l'accés sense token, login incorrecte, login correcte, obtenció de token i accés autenticat, però no inclou una petició de logout ni una invalidació real abans de reutilitzar l'estat. |
| verification | 1/1 | `comprova()` verifica codis HTTP i dades observables i executa `exit(1)` davant qualsevol asserció fallida; el final correcte usa `exit(0)`. |
| traceability | 0.5/0.5 | Hi ha tres commits actius i útils de R2M7, amb canvis de refactorització, prova i documentació/evidència, encara que estan concentrats en 36 minuts. |
| documentation | 0.8/1 | `README.md` documenta requisits, URL, credencials demo, ordre d'execució i enllaça `evidence/r2m7/verificacio.txt`; però descriu la denegació final com a token invalidat quan el script només el manipula i omet el logout. |
| ai_usage | 0.5/0.5 | `docs/ai-log.md` identifica la consulta a Gemini i diferencia l'ajuda rebuda de la personalització i comprovació executada. |
| code_quality | 2/2 | `tests/flux-r2.php` usa `BASE_URL`, credencials demo configurables, peticions cURL, token Bearer conservat entre peticions i assercions sobre HTTP i JSON; no crea temporals que requerisquen neteja. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA4 | 8/10 | RA4.f | La prova d'integració HTTP és executable i verificable, amb evidència real i control de fallades, però queda incomplet el pas obligatori de logout o invalidació real de la sessió/token. |

## Punts forts

- Prova HTTP executable a `tests/flux-r2.php` amb assercions automàtiques i codi d'eixida de fallada.
- URL i credencials configurables, token extret de la resposta i reutilitzat en una petició protegida.
- README, log d'IA i evidència d'execució vinculats explícitament a R2M7.

## Millores recomanades

- No hi ha una petició de logout ni una invalidació real del token; la prova final només concatena `"_trencat"` al token.
- La contrasenya correcta està escrita literalment com `123456` en la petició de login, encara que existeix la variable configurable `DEMO_PASSWORD`.
- La documentació afirma una invalidació que no concorda exactament amb el comportament implementat.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — tests/flux-r2.php, línies del login correcte:** Es declara `$demoPassword = getenv('DEMO_PASSWORD') ?: '123456'`, però el login correcte envia la cadena literal `'123456'`. Substituir la cadena literal per `$demoPassword` i comprovar el flux amb una credencial demo configurable.
- **Prioritat alta — tests/flux-r2.php, bloc final de reutilització del token:** La prova final usa `$token_extret . "_trencat"`; això verifica un token manipulat, no la invalidació produïda per logout. Afegir una petició explícita d'invalidació/logout, conservar el token anterior i comprovar després que la mateixa petició protegida retorna 401.
- **Prioritat mitjana — README.md i evidence/r2m7/verificacio.txt:** La documentació usa expressions com "token invàlid o invalidat", però el codi només altera el token i no executa logout. Actualitzar la documentació perquè descriga exactament el cas implementat o, preferiblement, documentar el nou pas de logout quan s'afiga.

## Bloquejos detectats

- El flux obligatori de logout o invalidació real del token no està implementat en la prova.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
