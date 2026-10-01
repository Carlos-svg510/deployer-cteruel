# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s02-processament-reintent-conservacio-dades`
- Commit avaluat: `b6b0b7740557ad3f363af1b57a506262bdc1eb4b`
- Motor: `openai`
- Nota provisional: **8.4/10**
- Suma de dimensions: **8.4/10**
- Confiança: **0.87**
- Requereix revisió docent: **No**

## Feedback

**Resultat provisional: 8,4/10.** El nucli de R2M2 està ben resolt: el formulari manté les dades després d'un error, permet el processament correcte i mostra un resum, amb validació de servidor i una pujada bàsica de fitxer. La documentació i la traçabilitat són localitzables en `README.md`, `evidence/r2m2/verificacio.txt` i els commits de R2M2. Per millorar, separa millor la lògica de la presentació, genera noms de fitxer no predictibles i valida també el MIME; afegir una prova executable o un pas explícit de reenviament corregit reforçaria la verificació.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 2.25/2.5 | Verificat en `src/reserva.php`: rep dades amb `$_POST`, valida en servidor, regenera el formulari amb valors conservats i mostra un resum quan `$reserva_guardada` és vàlida. |
| verification | 1.65/2 | `evidence/r2m2/verificacio.txt` descriu errors de mida i extensió, conservació de nom i servei i un cas correcte amb resum; no hi ha test executable i el reenviament corregit està documentat però no separat com a pas propi. |
| traceability | 0.85/1 | Els commits actius `e68db7b` i `3a5e4a` localitzen implementació i evidències de R2M2, amb missatges descriptius; la seqüència té dos commits útils, no tres fases diferenciades. |
| documentation | 1.35/1.5 | `README.md` identifica R2M2, explica com provocar errors i el cas correcte, i enllaça `src/reserva.php`, `docs/ai-log.md` i `evidence/r2m2/verificacio.txt`. |
| ai_usage | 0.45/0.5 | `docs/ai-log.md` és present i el `README.md` declara l'ajuda rebuda i la verificació del flux; la documentació específica de R2M2 no es veu completa en l'extracte disponible. |
| code_quality | 1.15/1.5 | `src/reserva.php` diferencia dades rebudes, validació, guardat i resum, i usa `htmlspecialchars()` segons el README; el fitxer concentra processament i presentació en 134 línies. |
| file_handling | 0.7/1 | Verificat en `src/reserva.php` i `evidence/r2m2/verificacio.txt`: camp relacionat, `$_FILES`, límit de 2 MB, extensió permesa, error de pujada i intent de guardat. No es comprova MIME realment i el nom `time() . '_' . basename(...)` és predictible i conserva part del nom del client. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA2 | 8.4/10 | RA2.a, RA2.b, RA2.c, RA2.d, RA2.e, RA2.f, RA2.g, RA2.h | El codi i les evidències de R2M2 mostren recepció i validació en servidor, reintent amb conservació de dades, processament del cas correcte, confirmació i pujada bàsica de fitxer. Queden limitacions en la verificació automatitzada i en la robustesa del nom i tipus del fitxer. |

## Punts forts

- Manté la continuïtat amb `src/reserva.php` i l'acció de reserva existent, en lloc de crear un formulari nou desconnectat.
- Conserva dades rebudes per `$_POST` i mostra una confirmació diferenciada mitjançant `$reserva_guardada`.
- Inclou evidències específiques en `evidence/r2m2/` i un README de l'entrega actual amb passos de prova.
- La pujada està vinculada al formulari i incorpora comprovacions bàsiques de mida, extensió i error.

## Millores recomanades

- La verificació és manual i no hi ha cap fitxer de test executable; el reenviament després de corregir la dada errònia queda explicat però no demostrat amb un cas separat.
- La validació del fitxer es basa en l'extensió i no en el MIME real.
- El nom generat amb `time()` és predictible i combina el temps amb el nom original del client.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — src/reserva.php: aproximadament el bloc inicial de processament i el HTML del formulari en el mateix fitxer:** La recepció, la validació, el guardat i la presentació HTML estan concentrats en un únic fitxer de 134 línies, cosa que dificulta localitzar cada responsabilitat. Separar com a mínim la preparació/validació de dades en un bloc curt i deixar la plantilla de presentació després, amb noms de variables i seccions clarament delimitats.
- **Prioritat alta — src/reserva.php: `$nom_arxiu_pujat = time() . '_' . basename($arxiu['name']);`:** El nom generat és predictible i depén parcialment del nom aportat pel client; el codi també valida una extensió però no el MIME real. Generar un nom aleatori amb `random_bytes` o `bin2hex`, conservar només una extensió permesa i afegir una comprovació MIME amb `finfo_file` abans de moure el fitxer.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
