# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s06-mini-api-autenticacio-client`
- Commit avaluat: `8b0f74cf24cc2de867df5d25701f54daa587067d`
- Motor: `openai`
- Nota provisional: **10/10**
- Suma de dimensions: **10/10**
- Confiança: **0.96**
- Requereix revisió docent: **No**

## Feedback

## Resultat provisional: 10/10

La mini API compleix el nucli de R2M6: login JSON amb `200`/`401`, token generat i comprovat en una ruta protegida, dades sensibles no exposades, contracte per a DWEC i proves externes amb `curl`. La traçabilitat i el registre d'IA també estan vinculats al microrepte actiu. Com a millores formatives, convé validar explícitament el JSON d'entrada, protegir millor l'escriptura concurrent del fitxer d'usuaris i separar la cerca del token de la resposta HTTP.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 5/5 | src/api/login.php rep JSON, valida les credencials amb verificarLogin(), genera i guarda un token; src/api/me.php comprova el Bearer contra els usuaris i retorna 401 si falta o és invàlid. |
| verification | 1/1 | evidence/r2m6/verificacio.txt aporta proves manuals reproduïbles amb curl per als casos 200 i 401 de login i de la ruta protegida, amb respostes JSON. |
| traceability | 0.5/0.5 | Els commits b965990a i 8b0f74c estan vinculats a R2M6 i mostren, respectivament, la implementació dels endpoints i la documentació/prova amb curl. |
| documentation | 1/1 | README.md documenta la URL base, mètodes, headers, body JSON, exemples 200/401, usuari demo, proves i limitacions conegudes del token i CORS. |
| ai_usage | 0.5/0.5 | docs/ai-log.md registra la consulta de R2M6, l'intent propi, l'ajuda rebuda, les decisions acceptades o descartades i la verificació posterior. |
| code_quality | 2/2 | Les respostes de login i perfil només exposen dades de perfil i token, no contrasenyes ni hashes; auth.php usa password_verify() i la proposta es manté dins de l'abast d'una mini API. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA4 | 10/10 | RA4.d, RA4.e | El lliurament demostra una API consumible des de client amb JSON, codis HTTP diferenciables, token comprovat en una ruta protegida, contracte documentat i proves externes. |

## Punts forts

- Implementació clara del flux POST de login i GET de perfil protegit.
- El token no és decoratiu: me.php el busca realment entre els usuaris i rebutja tokens absents o invàlids.
- Contracte per a DWEC i evidències amb curl ben localitzats a README.md i evidence/r2m6/verificacio.txt.
- No s'exposen contrasenyes ni hashes en les respostes.

## Millores recomanades

- La comprovació es basa en evidències textuals i no en un test executable automatitzat; per a este microrepte la prova manual reproduïble és acceptable.
- El token es guarda en clar dins de l'estructura d'usuaris, una limitació coherent amb el mecanisme simple però que convindria revisar en una evolució posterior.

## Com millorar les bones pràctiques de programació

- **Prioritat mitjana — src/api/login.php, línies de lectura de l'entrada JSON:** Es fa json_decode() i s'accedeix directament a $input['email'] i $input['password'] sense comprovar explícitament si el JSON és vàlid ni si $input és un array. Validar el resultat de json_decode() i retornar un 401 o 400 JSON controlat quan el body estiga buit o siga invàlid, evitant avisos i comportaments implícits.
- **Prioritat mitjana — src/api/login.php, file_put_contents(BASE_PATH . '/usuaris.json', ...):** La lectura i escriptura del fitxer d'usuaris no incorpora bloqueig, de manera que dos logins simultanis podrien sobreescriure canvis de token. Afegir LOCK_EX en l'escriptura i, si el projecte creix, encapsular la persistència dels usuaris en una funció responsable de lectura/escriptura.
- **Prioritat baixa — src/api/me.php, comparació $dades['api_token'] === $token_rebut:** La ruta protegida funciona, però la comparació del token està implementada directament dins del recorregut dels usuaris i barreja la cerca amb la resposta HTTP. Extraure una funció com buscarUsuariPerToken() que centralitze la comprovació i deixe el controlador centrat en interpretar la petició i construir la resposta.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
