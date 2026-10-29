# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s08-primera-peca-testable-poo-composer`
- Commit avaluat: `e28457b9bd4f46bd395b760361342bd80b04f833`
- Motor: `openai`
- Nota provisional: **6/10**
- Suma de dimensions: **7.5/10**
- Límit aplicat: **6/10**
- Confiança: **0.87**
- Requereix revisió docent: **Sí**

## Feedback

**Resultat provisional: 6/10.** La classe `App\ReglaEstatReserva` és una peça POO real, pura i ben provada amb PHPUnit; Composer i l'autoload també estan documentats. La puntuació queda limitada a 6 perquè `src/reserva.php` usa `$info_servei` sense una assignació visible en el fragment inspeccionat, de manera que cal confirmar docentment si el flux complet de reserva funciona realment. Cal corregir o verificar aquesta integració i afegir una prova funcional reproduïble de reserva vàlida.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 3.5/5 | src/composer.json declara PHPUnit i autoload PSR-4, src/bootstrap.php carrega vendor/autoload.php, i src/ReglaEstatReserva.php encapsula una regla real. La connexió amb reserva.php està implementada, però el flux mostra l'ús de $info_servei sense assignació visible, cosa que impedeix confirmar que la reserva completa continue funcionant. |
| verification | 0.5/1 | tests/ReglaEstatReservaTest.php conté tres casos executables i evidence/r2m8/verificacio.txt registra 3 tests i 3 assertions correctes. La no regressió web només està documentada manualment i queda en contradicció amb la incidència observada en src/reserva.php. |
| traceability | 0.5/0.5 | Hi ha tres commits actius i descriptius per a inici, refactorització i proves/tancament: c6ac0e9, c36a46a i e28457b. La seqüència cobreix dependències, classe, tests i documentació. |
| documentation | 0.8/1 | README.md identifica R2M8, explica l'autoload, la classe, l'ordre de PHPUnit, la no regressió i el pas previst cap a R3. evidence/r2m8/verificacio.txt aporta el resultat de PHPUnit, però la documentació de no regressió no dona passos i dades tan reproduïbles com el test automàtic. |
| ai_usage | 0.5/0.5 | docs/ai-log.md registra la consulta de R2M8, la ferramenta, la pregunta, l'ajuda acceptada o descartada i la verificació pròpia. |
| code_quality | 1.7/2 | src/ReglaEstatReserva.php és una classe final, curta, tipada i independent de globals, HTML, navegador i peticions. Els tres casos del test comproven una regla concreta. Es descompta per la integració incompleta o inconsistent observada en src/reserva.php. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA3 | 6/10 | RA3.d, RA3.g | Es verifica una primera peça POO importable amb Composer i PHPUnit, amb una regla de negoci provada sense navegador. La incidència en el flux de reserva impedeix acreditar completament la integració funcional i la no regressió. |

## Punts forts

- Classe de domini real i testable a src/ReglaEstatReserva.php, sense dependències directes de la capa web.
- Autoload PSR-4 i PHPUnit declarats en src/composer.json, amb execució documentada i resultat 3/3.
- Traçabilitat clara amb tres commits específics de R2M8 i un registre d'IA actual.

## Millores recomanades

- src/reserva.php usa $info_servei en la branca de reserva vàlida sense una assignació prèvia visible, fet que pot trencar el flux complet.
- La no regressió està descrita com una comprovació manual, però no inclou passos, dades i sortida reproduïble equivalents al test unitari.
- La integració de la classe no queda coberta per un test funcional específic de reserva.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — src/reserva.php, bloc de processament POST després de processarFitxerAdjunt():** Es referencia $info_servei['prioritat'], $info_servei['nom_format'], $info_servei['temps_estimat'] i $info_servei['recomanacions'], però en el fragment inspeccionat no es veu cap assignació de $info_servei a partir de $tipus_servei. Obtindre explícitament la informació amb obtenirInfoServei($tipus_servei) abans d'usar-la i afegir un test de reserva vàlida que confirme que la classe calcula l'estat i que el resum es genera.
- **Prioritat mitjana — tests/ReglaEstatReservaTest.php:** La prova cobreix tres combinacions de la classe, però no comprova la integració amb el flux que la instància des de src/reserva.php. Mantindre aquests tests unitaris i afegir una prova funcional mínima separada que execute una reserva vàlida amb dades controlades i verifique l'estat retornat.
- **Prioritat baixa — evidence/r2m8/verificacio.txt, secció 'Prova de no regressió web':** La verificació de no regressió indica que s'ha accedit manualment a reserva.php, però no especifica dades d'entrada, prerequisits ni resultat observable detallat. Documentar un cas reproduïble amb usuari, servei, adjunt, resultat esperat i resultat obtingut, o automatitzar-lo en un test de flux.

## Bloquejos detectats

- La incidència potencial de $info_servei en src/reserva.php requereix comprovació docent executant una reserva vàlida.
- La no regressió web declarada no queda confirmada de manera independent pel payload.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
