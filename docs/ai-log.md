# Registre d’ús d’IA
Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'històric s'arxiva a `docs/ai-log-history.md`.

### Consulta — R3M1 — Arrencada del nou projecte
* **Data i ferramenta:** 09/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com crear el primer flux de Laravel (Ruta -> Controlador -> Servei -> Vista) per entendre l'arquitectura MVC i preparar el healthcheck del R3M1.
* **Teoria o apunts consultats:** Apunts de R3 sobre el recorregut d'una petició a Laravel i la separació de responsabilitats.
* **Intent propi abans de preguntar:** Tenia Laravel instal·lat a la carpeta `r3/` però no tenia clar on col·locar la lògica de negoci (Servei) separada del Controlador.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel y educador. El objetivo es configurar la ruta de healthcheck / demostración del recorrido... (Prompt complet per crear RecorregutController, Service i Blade amb comentaris fàcils per a examen oral)".
* **Ajuda rebuda:** L'agent ha generat els fitxers a les carpetes correctes de l'arquitectura de Laravel (`app/Http/Controllers`, `app/Services`, `resources/views`, `routes/web.php`) i ha comentat el codi de forma didàctica.
* **Què he acceptat i què he descartat:** He acceptat l'estructura generada perquè compleix exactament amb el patró d'enrutament demanat als apunts del professor.
* **Com ho he comprovat:** Obrint la ruta `http://localhost/recorregut` amb Docker Sail encès i verificant que els paràmetres arriben a la vista.