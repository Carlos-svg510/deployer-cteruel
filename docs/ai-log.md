# Registre d’ús d’IA

Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'històric de consultes s'arxiva a `docs/ai-log-history.md`.

### Consulta — R2M7 — Automatització de Proves HTTP
* **Data i ferramenta:** 22/10/2026, Gemini.
* **Dubte o objectiu:** Com crear un script executable de terminal per testar la meua pròpia API.
* **Teoria o apunts consultats:** Ús de cURL intern en PHP (`curl_init`) i codis de sortida (`exit(0)` / `exit(1)`).
* **Intent propi abans de preguntar:** Només provava l'API fent peticions manualment a través del programa Postman.
* **Pregunta principal literal:** "Com automatitze en PHP els 5 passos que feia a mà (entrar sense permís, login mal, login bé, agafar el token i demanar dades) fent que el script falle si alguna cosa no quadra?"
* **Ajuda rebuda:** Gemini m'ha passat una base amb la llibreria `curl` per fer peticions per codi, incloent estructures amb capçaleres JSON i la funció `comprova()` que para el script si no es dóna el cas d'èxit.
* **Què he acceptat i què he descartat:** He acceptat el flux i l'organització d'assercions. He personalitzat les URL i mètodes a l'arquitectura concreta dels meus endpoints (login / me).
* **Com ho he comprovat:** Executant `php tests/flux-r2.php` per terminal i veient els "OK" verds i el codi d'eixida 0 final.