# Registre d’ús d’IA

Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'historial de consultes anteriors s'ha mogut a `docs/ai-log-history.md` per millorar la lectura.

# Registre d’ús d’IA

Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'històric de consultes s'arxiva a `docs/ai-log-history.md`.

### Consulta — R2M6 — Mini API d'Autenticació i JSON
* **Data i ferramenta:** 19/10/2026, Gemini.
* **Dubte o objectiu:** Com retornar una resposta JSON des de PHP en comptes de HTML i com gestionar tokens.
* **Teoria o apunts consultats:** Ús de `json_encode`, `file_get_contents('php://input')` i lectures de `HTTP_AUTHORIZATION`.
* **Intent propi abans de preguntar:** Al principi anava a fer el login per paràmetres POST normals del formulari en la API.
* **Pregunta principal literal:** "Com lligc un JSON que m'envien des del client per a fer el login, i com cree un token i el demane a la següent ruta?"
* **Ajuda rebuda:** Gemini m'ha mostrat que per a APIs s'ha de llegir `php://input`. Hem dissenyat la creació d'un token bàsic amb `bin2hex` guardant-lo al `usuaris.json` junt amb el compte de l'usuari.
* **Què he acceptat i què he descartat:** He implementat la separació d'arxius a la carpeta `api/`. He descartat l'ús d'estàndards com JWT (perquè és fora de l'abast del microrepte segons rúbrica).
* **Com ho he comprovat:** Seguint la guia de `curl` inclosa al `verificacio.txt` i observant els codis HTTP 200 i 401.