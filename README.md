# Centre de Biomecànica Ciclista — R2M1

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R2M1 — Entrada de dades i validació bàsica |
| Què he fet | He creat un formulari de sol·licitud de reserva amb text, llista i checkbox. He implementat la lectura defensiva en servidor (`$_POST`), mostrant errors, revisant contra valors permesos i escapant l'eixida HTML. |
| Com provar-ho | Arrancar Docker Compose, obrir `http://localhost:8115/reserva.php` i enviar el formulari amb dades incorrectes i correctes. |
| Evidències principals | Codi a `src/reserva.php`, [AI log](docs/ai-log.md), i [Log de proves i captures](evidence/r2m1/verificacio.txt). |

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
| **Camp buit** | Enviar sol·licitud sense omplir el nom. | Es mostra l'error de nom obligatori i no es processa la reserva. |
| **Checkbox desmarcat** | Enviar sense acceptar les condicions. | Detecta camp absent en `$_POST` (lectura defensiva) i mostra l'error. |
| **Opció manipulada** | Modificar HTML via inspector i enviar valor no llistat. | El servidor bloqueja la petició consultant la llista de valors permesos (`in_array`). |
| **Cas vàlid complet** | Omplir els 3 camps correctament. | Missatge d'èxit verd amb la dada del servei escapada (`htmlspecialchars`). |

Les evidències d'estos casos i les captures es troben a la carpeta `evidence/r2m1/`.

## Decisions tècniques i traçabilitat

- **Decisió:** Validació estricta i lectura defensiva amb `??` (null coalescing) i `in_array()`.
- **Motiu:** No ens podem fiar de la validació en client (navegador). Cal verificar al backend que l'opció triada no ha sigut manipulada per evitar errors de seguretat o corrupció de dades en el domini.
- Totes les dades de l'usuari s'escapen abans de pintar-les per pantalla.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. Usada estrictament per consultar funcions de validació defensiva en PHP (`??` i `in_array()`), sense delegar l'estructura de la prova ni les evidències avaluables.

## Pròxim pas

En R2M2 millorarem el formulari per no perdre les dades ja introduïdes per l'usuari quan hi haja un error, i guardarem la informació de la reserva de forma funcional en el servidor.