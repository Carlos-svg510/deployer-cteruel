# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s08-primera-peca-testable-poo-composer`
- Commit avaluat: `9f108c60753baf8304b58605e449f8919a4f5477`
- Motor: `openai`
- Nota provisional: **10/10**
- Suma de dimensions: **10/10**
- Confiança: **0.96**
- Requereix revisió docent: **No**

## Feedback

**Resultat provisional: 10/10.** Has implementat una primera peça POO real i testable: `App\ReglaEstatReserva` es carrega amb Composer, no depén del flux HTTP i té tres casos PHPUnit executats amb èxit. També has documentat una prova de no regressió de la reserva, el registre d'IA i una traçabilitat clara en diversos commits. Per a R3, el següent pas assumible és separar el processament de `src/reserva.php` de la presentació.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 5/5 | Verificats Composer i autoload PSR-4 a src/composer.json i src/bootstrap.php, la classe src/ReglaEstatReserva.php i la integració des de src/reserva.php; el flux de reserva continua funcionant segons evidence/r2m8/verificacio.txt. |
| verification | 1/1 | tests/ReglaEstatReservaTest.php comprova tres casos de la regla amb PHPUnit i evidence/r2m8/verificacio.txt registra 3 tests i 3 assercions correctes, a més de la prova manual de no regressió web. |
| traceability | 0.5/0.5 | Hi ha una seqüència clara de commits actius per a autoload i classe, proves, documentació i correcció final: c6ac0e9, c36a46a, e28457b i 71549f5. |
| documentation | 1/1 | README.md i evidence/r2m8/verificacio.txt expliquen què fa la classe, com executar PHPUnit, els resultats obtinguts, la no regressió i el pas pendent per a R3. |
| ai_usage | 0.5/0.5 | docs/ai-log.md registra la consulta actual de R2M8, l'ajuda rebuda, les decisions acceptades o descartades i la verificació pròpia. |
| code_quality | 2/2 | src/ReglaEstatReserva.php encapsula una regla real mitjançant paràmetres tipats i no usa HTML, superglobals ni la capa web; tests/ReglaEstatReservaTest.php la prova de manera aïllada. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA3 | 10/10 | RA3.d, RA3.g | La solució declara i carrega dependències, encapsula una regla de domini en una classe testable i aporta proves unitàries i de flux amb evidències reproduïbles. |

## Punts forts

- Classe de domini simple, real i independent del navegador o de les superglobals.
- Autoload PSR-4 i PHPUnit documentats i integrats en el projecte.
- Proves unitàries amb tres escenaris i comprovació explícita de no regressió del flux de reserva.
- Traçabilitat especialment clara mitjançant commits diferenciats per implementació, proves, documentació i correcció.

## Millores recomanades

- La prova de no regressió del flux web està documentada com a prova manual, no com un test funcional automatitzat específic de reserva.
- La integració continua concentrant processament i presentació en src/reserva.php, aspecte que queda raonablement identificat com a treball futur d'arquitectura.

## Com millorar les bones pràctiques de programació

- **Prioritat mitjana — src/reserva.php:** El fitxer combina autenticació, lectura de la petició, validació, pujada de fitxers, càlcul de la regla i renderització HTML en un únic flux llarg. En una iteració posterior, extraure primer el processament de la reserva a una funció o servei petit que reba dades ja normalitzades i deixar en el fitxer només la coordinació i la vista.
- **Prioritat baixa — src/ReglaEstatReserva.php:** La classe és curta i correcta, però no declara strict_types mentre el test sí que ho fa a tests/ReglaEstatReservaTest.php. Afegir declare(strict_types=1) a la classe i mantindre el mateix criteri en els fitxers PHP nous per fer més explícits els contractes dels paràmetres tipats.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
