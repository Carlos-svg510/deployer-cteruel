# Registre d’ús d’IA

Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'historial de consultes anteriors s'ha mogut a `docs/ai-log-history.md` per millorar la lectura.

### Consulta — R2M5 — Autenticació i Funcionalitat Protegida
* **Data i ferramenta:** 15/10/2026, Gemini.
* **Dubte o objectiu:** Com estructurar un sistema d'usuaris amb fitxers JSON temporals, protegir rutes i encriptar contrasenyes.
* **Teoria o apunts consultats:** Ús de `password_hash`, `password_verify` i protecció de controladors aturant l'execució amb HTTP 403.
* **Intent propi abans de preguntar:** Tenia previst només ocultar el botó de "Reservar" a la portada si l'usuari no estava loguejat.
* **Pregunta principal literal:** "Com puc protegir l'operació real de reserva perquè retorne un error si algú intenta entrar per URL directa sense login, i com guarde contrasenyes de forma segura en un fitxer JSON?"
* **Ajuda rebuda:** Gemini m'ha mostrat com aplicar `password_hash` en el registre. M'ha explicat la vulnerabilitat d'ocultar només HTML i m'ha ensenyat a protegir directament l'arxiu PHP del servidor bloquejant la pàgina i retornant un 403 amb `requereixLogin()`.
* **Què he acceptat i què he descartat:** He acceptat la creació de l'arxiu auxiliar `auth.php` i la protecció contundent de la reserva.
* **Com ho he comprovat:** Intentant entrar a `reserva.php` per URL (rep un 403 contundent). També he obert `usuaris.json` per comprovar visualment que no hi ha contrasenyes planes, només el Hash.
* **Dubtes pendents:** Cap per ara.