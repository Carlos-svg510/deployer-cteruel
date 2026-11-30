# Registre d’ús d’IA
Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'històric s'arxiva a `docs/ai-log-history.md`.

### Consulta — R3M7 — Localització (ca/es), proves d'idioma i tancament tècnic
* **Data i ferramenta:** 30/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com localitzar el flux de creació de reserva (`GET /reserva` i `POST /reserva`) en valencià (`ca`) i castellà (`es`) usant els catàlegs natius de Laravel (`lang/`), i comprovar en un test executable tant els missatges d'error/èxit com l'estat de la BBDD en ambdós idiomes.
* **Teoria o apunts consultats:** Enunciat i guia d'avaluació d'R3M7 (localització en dos idiomes, regressió des de còpia neta i tancament tècnic).
* **Intent propi abans de preguntar:** Tenia el flux d'alta tancat i autenticat, però necessitava crear la carpeta `lang/` amb les claus equivalents en `ca` i `es` i passar els missatges personalitzats al segon paràmetre de `$request->validate()`.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel... Localizar el flujo de creación de reserva (GET /reserva y POST /reserva) en dos idiomas: valenciano (ca) y castellano (es)... Crear el test Feature de R3M7 que verifica el flujo localizado (título, botón, error de validación, confirmación de éxito y estado de la BBDD) en ambos idiomas."
* **Ajuda rebuda:** L'agent ha creat `lang/ca/reserves.php` i `lang/es/reserves.php`, ha substituït els textos fixos de `reserva.blade.php` i `ReservaController@store` per crides a `__('reserves....')`, ha actualitzat `APP_LOCALE=ca` a `r3/.env.example` i ha creat `ReservaLocalitzacioTest.php`.
* **Què he acceptat i què he descartat:** He acceptat traduir el flux de creació de reserva mantenint les mateixes 9 claus als dos catàlegs i descartant un selector visual d'idioma (opcional i fora del mínim obligatori).
* **Com ho he comprovat:** Executant `./vendor/bin/sail artisan migrate:fresh --seed` i `./vendor/bin/sail test` amb 22 tests passats (89 assercions) en verd, incloent els dos idiomes i tota la regressió d'R3.