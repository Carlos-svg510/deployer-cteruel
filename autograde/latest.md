# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s01-entrada-validacio-basica`
- Commit avaluat: `dac41bd879efbe3507cba1f26aa5bd38dd7391e6`
- Motor: `openai`
- Nota provisional: **8.3/10**
- Suma de dimensions: **8.3/10**
- Confiança: **0.88**
- Requereix revisió docent: **Sí**

## Feedback

**Resultat provisional: 8,3/10.** El nucli de R2M1 està ben resolt en `src/reserva.php`: formulari de reserva real, recepció amb `$_POST`, lectura defensiva, validació del `select`, checkbox i errors visibles. `README.md` i `evidence/r2m1/verificacio.txt` permeten reproduir els casos principals. La nota queda limitada per la traçabilitat no verificable més enllà del commit actual i per les credencials literals de `docker-compose.yml`, que requereixen revisió docent. Les captures consten com a presents però no inspeccionades.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 3.3/3.5 | Verificat en src/reserva.php: el formulari de reserva conté text, select i checkbox, usa method POST i rep les dades amb $_POST; src/index.php i src/serveis.php enllacen amb l'acció de reserva. |
| verification | 1.6/2 | El codi genera errors reals per nom buit, opció no permesa i checkbox absent; evidence/r2m1/verificacio.txt descriu els casos incorrecte i correcte, però les captures estan presents però no inspeccionades. |
| traceability | 0.4/1 | El commit actiu inclou README.md, src/reserva.php i evidence/r2m1/verificacio.txt, però el payload només aporta un commit i no permet verificar una seqüència de tres commits o un registre temporal equivalent. |
| documentation | 1.5/1.5 | README.md identifica R2M1, explica l'arrancada i descriu passos reproduïbles per al cas buit, checkbox absent, opció manipulada i cas correcte, amb enllaç a evidence/r2m1/verificacio.txt. |
| ai_usage | 0.5/0.5 | docs/ai-log.md inclou una entrada específica de R2M1 amb consulta, ajuda acceptada, decisions pròpies i comprovacions declarades. |
| code_quality | 1/1.5 | src/reserva.php fa lectures defensives amb ??, valida el select contra una llista i escapa els missatges mostrats; tanmateix, docker-compose.yml exposa credencials de base de dades en text clar i la comprovació usa in_array sense comparació estricta. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA2 | 8.3/10 | RA2.a, RA2.b, RA2.c, RA2.d | El nucli de R2M1 està implementat i documentat en src/reserva.php i README.md: entrada POST, validació de servidor, error visible, opció tancada i checkbox. La valoració queda reduïda per la credencial en docker-compose.yml, la traçabilitat limitada al commit aportat i les captures no inspeccionades. |

## Punts forts

- Formulari de reserva contextualitzat amb el producte i connectat des de la navegació de la landing.
- Lectura defensiva dels camps i validació de l'opció tancada en servidor amb error visible.
- README.md i evidence/r2m1/verificacio.txt descriuen proves negatives, manipulació del select i cas correcte.
- Registre d'IA específic del microrepte amb verificació declarada.

## Millores recomanades

- docker-compose.yml conté MYSQL_ROOT_PASSWORD i MYSQL_PASSWORD en text clar; requereix revisió docent i correcció de configuració abans de validar definitivament.
- Les captures evidence/r2m1/error-buit.png i evidence/r2m1/reserva-ok.png consten com a presents però no han sigut inspeccionades en este payload.
- La traçabilitat aportada permet localitzar el canvi actual, però no verifica l'evolució en diversos commits.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — docker-compose.yml, bloc services.db.environment:** Les variables MYSQL_ROOT_PASSWORD i MYSQL_PASSWORD tenen valors literals dins del repositori. Substituir els valors per variables d'entorn gestionades fora del repositori, mantindre només un fitxer d'exemple sense secrets i revisar si les credencials han quedat exposades en l'historial.
- **Prioritat mitjana — src/reserva.php, condició !in_array($tipus_servei, $serveis_permesos):** La llista d'opcions es valida en servidor, però in_array s'utilitza sense el tercer paràmetre de comparació estricta. Usar in_array($tipus_servei, $serveis_permesos, true) per deixar explícit que només s'accepten cadenes exactament iguals als valors permesos.

## Bloquejos detectats

- Credencials de base de dades visibles en docker-compose.yml; la regla de dades sensibles exigeix revisió docent i correcció abans de validar el microrepte.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
