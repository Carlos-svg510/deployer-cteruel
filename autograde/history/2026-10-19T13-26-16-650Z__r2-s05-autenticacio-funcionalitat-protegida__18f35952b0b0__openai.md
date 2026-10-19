# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s05-autenticacio-funcionalitat-protegida`
- Commit avaluat: `18f35952b0b0c48b64651ca9ed86ce205cb84422`
- Motor: `openai`
- Nota provisional: **9.8/10**
- Suma de dimensions: **9.8/10**
- Confiança: **0.94**
- Requereix revisió docent: **No**

## Feedback

**Resultat provisional: 9,8/10.**

El microrepte està funcionalment resolt: el registre guarda hashes, el login verifica amb `password_verify`, la sessió identifica l'usuari, el logout la destrueix i `src/reserva.php` bloqueja l'accés directe no autenticat amb 403. La documentació, el registre d'IA i la traçabilitat són sòlids. Per completar la verificació, afegiu una prova explícita amb credencial incorrecta i el resultat esperat.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 5/5 | Verificat a src/auth.php, src/registre.php, src/login.php, src/logout.php i src/reserva.php: registre amb password_hash, login amb password_verify, sessió, logout i reserva protegida amb requereixLogin(). |
| verification | 0.8/1 | README.md i evidence/r2m5/verificacio.txt documenten registre, hash, accés directe denegat amb 403, accés autenticat i logout; no queda documentat de forma explícita un cas reproduïble de credencial incorrecta. |
| traceability | 0.5/0.5 | commit_evidence.history mostra quatre commits actius útils i descriptius per a implementació, protecció, documentació i evidències, entre les 16:22 i les 17:07. |
| documentation | 1/1 | README.md identifica R2M5, enllaça fitxers concrets, descriu usuaris/hash, passos de prova i casos denegat i permés; evidence/r2m5/verificacio.txt amplia la comprovació. |
| ai_usage | 0.5/0.5 | docs/ai-log.md conté el registre específic de R2M5 amb eina, dubte, ajuda acceptada, decisions i comprovacions realitzades. |
| code_quality | 2/2 | El control és de servidor: src/reserva.php crida requereixLogin() abans de processar la reserva; src/auth.php usa password_hash/password_verify, regenera la sessió i src/logout.php invalida la sessió. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA4 | 9.8/10 | RA4.d, RA4.e | El nucli d'autenticació i autorització funcional està verificat en el codi i en les evidències del microrepte; només falta explicitar una prova separada de credencial incorrecta. |

## Punts forts

- Protecció real de la ruta src/reserva.php amb HTTP 403 abans d'executar l'operació.
- Ús coherent de password_hash i password_verify amb identificador d'usuari en sessió.
- Traçabilitat activa clara amb commits separats per implementació, protecció, documentació i evidències.

## Millores recomanades

- No hi ha una prova documentada específicament per a un login amb contrasenya incorrecta.
- No s'han aportat tests executables; la verificació és manual i documental, encara que és reproduïble.

## Com millorar les bones pràctiques de programació

- **Prioritat mitjana — src/auth.php: funció requereixLogin():** La funció de control d'accés construeix directament una resposta HTML extensa dins de la lògica d'autenticació. Separar la decisió d'autorització de la presentació: retornar o establir el codi 403 en una funció curta i delegar el missatge HTML a una plantilla o resposta específica.
- **Prioritat baixa — src/registre.php: processament POST:** El registre només comprova que els camps no estiguen buits abans de cridar registrarUsuari(). Afegir validacions concretes i assumibles per a l'email i una longitud mínima de contrasenya abans de generar el hash, mantenint els errors visibles al formulari.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
