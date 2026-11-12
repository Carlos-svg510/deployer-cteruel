# Registre d’ús d’IA
Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'històric s'arxiva a `docs/ai-log-history.md`.

### Consulta — R3M2 — Migracions, Seeders i Eloquent
* **Data i ferramenta:** 12/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com modelar la persistència a Laravel (Migracions i Models) i poblar la base de dades automàticament sense usar PhpMyAdmin manualment.
* **Teoria o apunts consultats:** Apunts R3M2 sobre "Arrays vs BBDD real" i l'ús de `migrate:fresh --seed`.
* **Intent propi abans de preguntar:** Tenia clar l'esquema relacional (Usuari té Reserves, Servei té Reserves), però desconeixia la sintaxi exacta per definir els `hasMany` i `belongsTo` als models.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel... Crea los Modelos y Migraciones para el microreto R3M2 (Servei, Reserva, User)... Crea los Seeders y un controlador de lectura..."
* **Ajuda rebuda:** L'agent ha generat les migracions i models respectant les relacions d'Eloquent, ha creat els Seeders per introduir usuaris i reserves falses, i ha muntat el controlador per demostrar la lectura. Ha afegit comentaris didàctics per facilitar l'estudi.
* **Què he acceptat i què he descartat:** He acceptat l'esquema de dades perquè encaixa perfectament amb el domini del meu projecte biomecànic.
* **Com ho he comprovat:** Llançant `sail artisan migrate:fresh --seed` a la terminal i visitant la ruta `/historial-demo` per veure les dades renderitzades.