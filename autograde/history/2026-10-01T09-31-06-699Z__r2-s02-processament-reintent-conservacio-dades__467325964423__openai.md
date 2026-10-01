# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s02-processament-reintent-conservacio-dades`
- Commit avaluat: `467325964423bb43cc50baf7471373a2e20258dc`
- Motor: `openai`
- Nota provisional: **8.4/10**
- Suma de dimensions: **8.4/10**
- Confiança: **0.84**
- Requereix revisió docent: **No**

## Feedback

**Resultat provisional: 8,4/10.** El flux R2M2 està implementat i documentat: l'error es genera al servidor, les dades es conserven, es pot reenviar el formulari corregit i es mostra una confirmació. La pujada de fitxers cobreix el mínim funcional i té proves manuals, però baixa la puntuació perquè el nom creat amb `time()` és predictible, es conserva `basename()` del client i no es comprova el MIME real. Com a millora formativa prioritària, reforça el nom i la validació del fitxer.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 4.5/5 | Verificat en src/reserva.php i evidence/r2m2/verificacio.txt: la mateixa reserva rep dades per POST, mostra error de servidor, conserva nom, servei i checkbox, permet reenviar i mostra un resum correcte. |
| verification | 0.8/1 | README.md i evidence/r2m2/verificacio.txt descriuen casos d'error de fitxer, conservació de dades i confirmació; la prova és manual i les captures no han sigut inspeccionades directament. |
| traceability | 0.45/0.5 | La seqüència inclou commits de funcionalitat, documentació/evidències i correcció de permisos, amb missatges relacionats amb R2M2 i fitxers localitzables. |
| documentation | 0.9/1 | README.md identifica R2M2, explica l'execució, els casos d'error, el reintent, la confirmació i enllaça src/reserva.php i evidence/r2m2/verificacio.txt. |
| ai_usage | 0.5/0.5 | docs/ai-log.md registra consultes d'IA relacionades amb la sintaxi de repoblació i la pujada de fitxers, així com decisions pròpies i comprovacions. |
| code_quality | 0.8/1 | src/reserva.php diferencia dades rebudes, validació, error i resum, usa htmlspecialchars per a la sortida i prepara value, selected i checked; manté, però, presentació i processament en el mateix fitxer. |
| file_handling | 0.45/1 | Hi ha intent funcional connectat al formulari amb $_FILES, límit de 2MB, extensió permesa, comprovació d'error i move_uploaded_file, documentat amb casos acceptat i rebutjat; el nom generat continua incorporant basename del client i és predictible amb time(), i no es verifica MIME. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA2 | 8.4/10 | RA2.a, RA2.b, RA2.c, RA2.d, RA2.e, RA2.f, RA2.g, RA2.h | El nucli de RA2 està ben cobert en src/reserva.php: recepció i validació de dades, tractament de l'error, conservació per al reintent, processament correcte, confirmació i intent bàsic de pujada de fitxer. |

## Punts forts

- Manté la continuïtat amb el formulari de reserva de R2M1 mitjançant src/reserva.php i l'enllaç des de src/index.php.
- Conserva dades reals de $_POST en el reintent, incloent el text, el select i el checkbox, en lloc d'usar literals fixos.
- Inclou documentació i evidències específiques de R2M2, amb commits diferenciats d'implementació, verificació i documentació.

## Millores recomanades

- La pujada només valida l'extensió i no el MIME, i el nom time().'_'.basename($arxiu['name']) és predictible i depén del nom del client.
- La prova aportada és manual i el test_files del payload està buit; no hi ha una prova executable automatitzada.
- El codi barreja processament PHP, HTML i CSS inline dins de src/reserva.php, cosa que dificulta mantenir responsabilitats curtes.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — src/reserva.php: `$nom_arxiu_pujat = time() . '_' . basename($arxiu['name']);`:** El nom de guardat és predictible i conserva part del nom proporcionat pel client. Genera un identificador aleatori amb una extensió derivada d'una validació del servidor i guarda'l sense reutilitzar el nom original.
- **Prioritat mitjana — src/reserva.php: bloc d'upload amb `pathinfo($arxiu['name'], PATHINFO_EXTENSION)` i `in_array($extensio, $extensions_permeses, true)`:** La validació del fitxer es basa només en l'extensió declarada pel nom, sense comprovar el MIME real. Afig una comprovació MIME assumible, per exemple amb `finfo_file`, mantenint també el límit de mida i el tractament explícit de l'error de pujada.
- **Prioritat baixa — src/reserva.php: bloc `<style>` i plantilla HTML en el mateix fitxer que el processament POST:** La lògica de servidor, la presentació i els estils estan concentrats en un únic fitxer extens. En una iteració posterior, mou els estils a src/style.css i deixa en reserva.php només la preparació de dades i la plantilla mínima del formulari.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
