# Registre d’ús d’IA
Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'històric s'arxiva a `docs/ai-log-history.md`.

### Consulta — R3M3 — Primer cas d'ús complet (End-to-End a Laravel)
* **Data i ferramenta:** 13/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com migrar el formulari de reserves de R2 a Laravel, implementant un flux MVC complet (Ruta -> Controlador de formulari i validació -> BBDD -> Redirecció i Missatge Flash).
* **Teoria o apunts consultats:** Apunts MT09 "On pose la lògica", que delimita què fa el controlador (rebre, validar format, delegar a model/servei).
* **Intent propi abans de preguntar:** Tenia els models i les taules (Servei, Reserva) creades en el R3M2, però no sabia com emprar la variable `$request->validate()` per estalviar els 'ifs' manuals de validació.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel... Migrar la lógica de crear una reserva... Crea el controlador ReservaController. Crea los métodos create y store... (Instruccions dividides en 2 blocs per a Rutes/Controlador i posteriorment per a Vistes Blade, amb comentaris explicatius curts)".
* **Ajuda rebuda:** L'agent ha construït el `ReservaController` amb validacions de Laravel (incloent-hi la verificació contra la BBDD `exists:serveis,id`), ha inserit la reserva a través d'Eloquent i ha creat la plantilla Blade amb la directiva `@csrf` i la gestió d'errors (`@error`). Totes les línies han sigut comentades en valenciano de manera didàctica per facilitar la defensa oral.
* **Què he acceptat i què he descartat:** S'ha acceptat l'ús d'un `user_id` forçat (hardcoded a 1) per al mètode `store`, descartant temporalment l'autenticació real perquè això s'abordarà al microrepte R3M5. S'ha descartat pujar el fitxer adjunt fins tenir tancat el flux net sense arxius, seguint les directrius d'orientació del professorat.
* **Com ho he comprovat:** Forçant l'enviament de dades buides per verificar els errors de retorn al formulari, i cursant una reserva d'èxit per comprovar l'aparició en l'historial amb missatge flash.