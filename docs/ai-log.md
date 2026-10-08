# Registre d’ús d’IA

Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'historial de consultes anteriors s'ha mogut a `docs/ai-log-history.md` per millorar la lectura i no saturar l'avaluador.

### Consulta — R2M4 — Sessions, Cookies i $_SERVER
* **Data i ferramenta:** 08/10/2026, Gemini.
* **Dubte o objectiu:** Com aplicar l'estat temporal al projecte i no confondre sessions amb cookies.
* **Teoria o apunts consultats:** Teoria de R2 sobre HTTP Stateless, `$_SESSION`, `setcookie()` i `$_SERVER`.
* **Intent propi abans de preguntar:** Coneixia `session_start()` però no sabia on guardar exactament el "bootstrap" per tenir rutes absolutes que no es trencaren.
* **Pregunta principal literal:** "Com separe la validació d'arxius en un altre fitxer, com faig un bootstrap de la sessió i com marque l'últim servei visitat amb una cookie?"
* **Ajuda rebuda:** S'ha estructurat un `bootstrap.php` global per la sessió i la constant `BASE_PATH`. He après a diferenciar la recuperació d'estat a `reserva.php` (amb botó d'invalidació) respecte a l'assignació de galetes no sensibles a `index.php`.
* **Què he acceptat i què he descartat:** He acceptat la detecció del dispositiu via `HTTP_USER_AGENT` mostrant-ho per pantalla, però no ho utilitze per a control de seguretat.
* **Com ho he comprovat:** Recarregant la pàgina a la meitat d'una reserva he comprovat l'aparició de l'avís "Hem recuperat l'esborrany". Després d'enviar-ho, la pàgina d'inici em suggeria la meua elecció guardada a la galeta.
* **Dubtes pendents:** Cap per ara.