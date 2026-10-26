# Registre d’ús d’IA

Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'històric s'arxiva a `docs/ai-log-history.md`.

### Consulta — R2M8 — POO, Composer i PHPUnit
* **Data i ferramenta:** 26/10/2026, Gemini.
* **Dubte o objectiu:** Com encapsular una regla de negoci en una classe PHP, connectar-la a Composer i fer-li un test unitari.
* **Teoria o apunts consultats:** Estàndard PSR-4 per autoloading, creació de classes pures i asercions amb PHPUnit.
* **Intent propi abans de preguntar:** Tenia la funció `calcularEstatReserva` mesclada amb altres funcions procedurals a `regles.php`.
* **Pregunta principal literal:** "Com faig que composer.json carregue automàticament la meua nova classe ReglaEstatReserva sense usar require_once, i com li passe un test amb PHPUnit?"
* **Ajuda rebuda:** Gemini m'ha mostrat com estructurar l'espai de noms (`namespace App;`) i afegir el bloc `autoload` al `composer.json`. També m'ha donat l'estructura d'un arxiu de test heretant de `TestCase` per provar els tres escenaris possibles de la classe.
* **Què he acceptat i què he descartat:** He implementat la classe pura (sense globals ni HTML). He descartat fer un MVC complet o passar l'accés a dades a objectes per mantenir-me estrictament als límits del microrepte.
* **Com ho he comprovat:** Llançant `./vendor/bin/phpunit` i comprovant l'OK verd de les 3 asercions, a més d'entrar a la web per comprovar que la reserva continua funcionant (no regressió).