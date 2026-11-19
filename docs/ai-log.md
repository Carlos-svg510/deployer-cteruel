# Registre d’ús d’IA
Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'històric s'arxiva a `docs/ai-log-history.md`.

### Consulta — R3M4 — Components Blade, PATCH, DELETE i proves de manteniment
* **Data i ferramenta:** 19/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com crear un component Blade anònim reutilitzable en dues vistes, implementar les operacions `PATCH` i `DELETE` amb `@method` i `@csrf`, aplicar una regla que impedisca esborrar reserves confirmades i cobrir-ho amb proves Feature.
* **Teoria o apunts consultats:** Guia d'R3M4 sobre mètodes HTTP (`PATCH` vs `PUT`, `DELETE`), components Blade i proves de regressió.
* **Intent propi abans de preguntar:** Tenia clara la diferència entre editar un estat (`PATCH`) i esborrar un registre (`DELETE`), però necessitava la sintaxi exacta de `@props` als components Blade i del *Route Model Binding* per al 404 automàtic.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel... Implementar un componente Blade reutilizable, actualización con PATCH y eliminación controlada con DELETE sobre el recurso Reserva... Crear los tests Feature para R3M4 y reforzar la comprobación de BBDD de R3M3."
* **Ajuda rebuda:** L'agent ha creat el component `estat-badge.blade.php`, els mètodes `edit`, `update` i `destroy` a `ReservaController`, la vista `reserva-editar.blade.php`, els enllaços a `historial-demo.blade.php` i els tests `ReservaMantenimentTest.php`, tot amb comentaris curts en valencià.
* **Què he acceptat i què he descartat:** He acceptat usar `PATCH` (actualització parcial de servei i estat) i no `PUT` (substitució completa), i mantindre l'operació sense transacció artificial perquè només modifica una sola fila.
* **Com ho he comprovat:** Executant `./vendor/bin/sail test` (tots els tests de R3M3 i R3M4 en verd) i provant manualment al navegador `http://localhost:8080/historial-demo`.