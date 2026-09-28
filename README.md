# Centre de Biomecànica Ciclista — R2M2

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R2M2 — Processament, reintent i confirmació |
| Què he fet | He implementat la conservació de dades (`value`, `selected`, `checked`) perquè l'usuari no perda la informació introduïda si s'equivoca. He afegit la validació de fitxers (`$_FILES`, limitant mida i extensió) i una pantalla de resum/confirmació quan la reserva és correcta. |
| Com provar-ho | Arrancar Docker Compose, obrir `http://localhost:8115/reserva.php`, forçar un error per veure com es mantenen els valors, i després fer-ho bé per veure la pantalla de resum. |
| Evidències principals | Codi a `src/reserva.php`, [AI log](docs/ai-log.md), i [Log de proves i captures](evidence/r2m2/verificacio.txt). |

## Com executar-lo

Des de l'arrel del projecte, assegura't de tindre els ports lliures i executa:

```bash
docker compose up -d
```

| Servei | Funció | Accés |
|---|---|---|
| **web** | Apache executa PHP i servix la web | http://localhost:8115/ |
| **db** | Base de dades MySQL | Interna (xarxa Docker) |
| **phpmyadmin** | Gestió visual de la BD | http://localhost:8215/ |

Per parar els serveis: `docker compose down`

## Com verificar-lo

Obri http://localhost:8115/reserva.php al navegador i realitza les següents comprovacions:

| Cas de prova | Acció / Entrada | Resultat esperat pel Servidor |
|---|---|---|
| **Error amb reintent** | Introduir nom, triar servei, NO acceptar condicions i enviar. | Mostra l'error. El nom i el servei s'han mantingut escrits gràcies a la reconstrucció del formulari. |
| **Error de fitxer** | Pujar un document `.txt` o un PDF de més de 2MB. | El servidor rebutja la petició, validant l'extensió i la mida de l'arxiu. |
| **Confirmació (Cas vàlid)** | Omplir els 3 camps correctament i pujar un JPG/PDF vàlid. | El formulari desapareix i es mostra un ticket blau resumint les dades processades i guardades funcionalment. |

Les evidències d'estos casos i les captures es troben a la carpeta `evidence/r2m2/`.

## Decisions tècniques i traçabilitat

- **Decisió:** Ús de `htmlspecialchars()` combinat amb condicions ternàries per repoblar `value`, `selected` i `checked`.
- **Motiu:** Millorar l'experiència de l'usuari evitant que perda dades per un error simple, evitant sempre imprimir variables no escapades per seguretat.
- **Decisió fitxers:** Afegir l'atribut `enctype="multipart/form-data"` i comprovar l'extensió i el codi d'error en servidor, emmagatzemant l'arxiu en un directori `uploads/` amb un nom segur (`time()`).

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. Usada estrictament per consultar l'ús d'operadors ternaris en plantilles HTML incrustades amb PHP i per recordar la sintaxi bàsica de pujada segura de fitxers (`$_FILES` i `move_uploaded_file`).

## Pròxim pas

En R2M3 aplicarem lògica de programació addicional (arrays, funcions i regles de negoci específiques) per treballar amb les dades que ja som capaços de recollir i guardar.