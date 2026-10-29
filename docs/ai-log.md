# Registre d’ús d’IA
Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'històric s'arxiva a `docs/ai-log-history.md`.

### Consulta — R2M9 — Persistència i PDO
* **Data i ferramenta:** 29/10/2026, Gemini.
* **Dubte o objectiu:** Com extreure la connexió de BBDD perquè no queden secrets pujats a GitHub i com inserir les reserves.
* **Teoria o apunts consultats:** Ús de PDO per a BBDD en PHP, preparació de consultes per evitar injeccions de codi (`prepare`/`execute`), i l'ús del patró de configuració fora del repositori.
* **Intent propi abans de preguntar:** Tenia previst ficar la contrasenya del root de Docker directament dins del fitxer de codi.
* **Pregunta principal literal:** "Com separe la configuració de connexió del codi principal per evitar pujar secrets, i com guarde el nom d'un usuari com `Marc D'Alcoi` sense que les cometes trenquen la sentència SQL?"
* **Ajuda rebuda:** Gemini m'ha ensenyat a utilitzar un fitxer `config/database.php` exclòs pel `.gitignore`, i un `database.example.php` públic. A més, hem aplicat els *Prepared Statements* de PDO.
* **Què he acceptat i què he descartat:** He implementat l'alta (INSERT) i la lectura posterior (SELECT a `historial.php`). S'ha descartat utilitzar llibreries de fitxers `.env` o ORM complexes per mantindre la simplicitat exigida en R2.
* **Com ho he comprovat:**