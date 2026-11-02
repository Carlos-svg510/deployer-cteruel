# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s09-persistencia-minima-bbdd-php`
- Commit avaluat: `cf4dbe9465e90b2a4eb131cf1e31593b0e35f892`
- Motor: `openai`
- Nota provisional: **9.25/10**
- Suma de dimensions: **9.25/10**
- Confiança: **0.91**
- Requereix revisió docent: **Sí**

## Feedback

## Resultat provisional

La persistència mínima està pràcticament completa i ben demostrada: reserves guardades en MySQL amb PDO, `INSERT` i `SELECT` preparats, configuració separada i evidències de supervivència en l'historial i phpMyAdmin.

Per al tancament docent cal revisar directament `database/schema.sql`, perquè el fitxer consta al manifest però no s'ha inclòs el seu contingut, i completar el camp de comprovació de `docs/ai-log.md`. També seria positiu afegir un test executable específic de la persistència.

**Proposta d'ampliació:** no presentada formalment perquè falta `docs/r2-ampliacio.md`.

## Proposta d’ampliació del repte (pendent de validació docent)

Proposta: **0/1**. No suma a la nota del microrepte.

No s'ha presentat formalment la candidatura d'ampliació requerida: el manifest indica que docs/r2-ampliacio.md no existeix i la declaració és nul·la. Les millores de PDO i persistència són el nucli obligatori de R2M9, no una ampliació acreditable.

- README.md descriu la persistència PDO, l'alta, la lectura i el pas previst a R3.
- src/Database.php mostra centralització de la connexió i consultes preparades en els fluxos.
- docs/r2-ampliacio.md: no present segons repository_manifest; declaració de l'ampliació nul·la.

- Cal presentar docs/r2-ampliacio.md amb una millora integrada sobre el repte complet.
- Cal enllaçar-hi implementació i proves específiques i explicar què es defensarà oralment.
- La revisió docent ha de confirmar primer el nucli complet del Repte 2.


## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 4.5/5 | La connexió PDO, l'INSERT de reserves i el SELECT de l'historial estan verificables en src/Database.php, src/reserva.php i src/historial.php, amb evidència visual de persistència. database/schema.sql consta al manifest i és referenciat, però el seu contingut no ha sigut inspeccionat en el fragment recollit. |
| verification | 1/1 | README.md, evidence/r2m9/verificacio.txt i les captures mostren una alta amb el nom Marc D'Alcoi, la lectura posterior i la presència dels registres en MySQL/phpMyAdmin. |
| traceability | 0.5/0.5 | Hi ha diversos commits R2M9 diferenciats per esquema, connexió, alta/lectura, documentació i ajust de configuració, culminats amb la integració. |
| documentation | 1/1 | README.md documenta Docker Compose, la creació manual de la taula, la configuració local, les rutes d'alta i lectura i l'evolució prevista per a R3. |
| ai_usage | 0.25/0.5 | docs/ai-log.md identifica la consulta, l'intent inicial, l'ajuda acceptada i la decisió tècnica, però el camp final de comprovació queda inacabat en l'evidència recollida. |
| code_quality | 2/2 | src/Database.php centralitza PDO, desactiva les emulated prepares i configura errors; src/reserva.php i src/historial.php usen prepare/execute. La configuració real queda fora del repositori i només s'aporten fitxers example. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA6 | 9.25/10 | RA6.a, RA6.b, RA6.c, RA6.d, RA6.f | La persistència mínima real de reserves queda implementada amb MySQL/PDO, esquema referenciat, configuració separada, alta, lectura, consultes preparades, evidències i traçabilitat; resta pendent inspeccionar directament el contingut de database/schema.sql i completar la comprovació de l'AI log. |

## Punts forts

- Persistència real d'una dada significativa del domini: reserves de serveis biomecànics.
- Consultes preparades en INSERT i SELECT, inclosa una prova amb una cometa simple.
- Connexió centralitzada i separació de credencials mitjançant database.example.php i fitxer local ignorat.
- Evidències visuals coherents amb les dades persistides en la web i en phpMyAdmin.

## Millores recomanades

- El contingut de database/schema.sql consta com a present però no ha sigut inspeccionat directament en el payload.
- La comprovació final de docs/ai-log.md queda incompleta.
- No s'ha aportat un test executable específic de persistència; la verificació és manual i visual.

## Com millorar les bones pràctiques de programació

- **Prioritat mitjana — src/Database.php: bloc catch de PDOException:** La RuntimeException incorpora directament $e->getMessage(), que pot exposar detalls interns de connexió en una resposta si arriba a la capa web. Registrar el detall tècnic en un log del servidor i retornar a l'usuari un missatge genèric de connexió fallida.
- **Prioritat baixa — src/reserva.php i src/historial.php:** Les dues pàgines obtenen la connexió i executen directament la consulta dins de scripts que també contenen la presentació HTML. En una iteració posterior, extreure les operacions de reserva i historial a funcions o una classe de servei/repositori menuda, mantenint les plantilles centrades en la presentació.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
