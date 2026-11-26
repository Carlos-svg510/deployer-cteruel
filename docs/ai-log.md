# Registre d’ús d’IA
Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'històric s'arxiva a `docs/ai-log-history.md`.

### Consulta — R3M6 — Esdeveniments, Listener, Mailable i proves amb Mail::fake()
* **Data i ferramenta:** 26/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com emetre un esdeveniment de domini (`ReservaActualitzada`) en actualitzar una reserva, connectar un listener (`EnviaCorreuReservaActualitzada`) que envie un Mailable amb dades reals del domini i provar els tres casos obligatoris (èxit, error i 403) amb `Mail::fake()`.
* **Teoria o apunts consultats:** Orientació tècnica d'R3M6 sobre Events, Listeners, Mailables, `event:list` i `Mail::fake()`.
* **Intent propi abans de preguntar:** Tenia clar que l'esdeveniment havia d'anar a `ReservaController@update` després de guardar a BBDD, però necessitava estructurar el Mailable (`envelope()` i `content()`) i les assercions de `Mail::fake()` per al destinatari i recompte.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel... Arreglar el nombre de ruta de R3M5 e implementar un evento de dominio, un listener y un correo Mailable al actualizar una reserva... Crear los tests Feature de R3M6 con Mail::fake() para los 3 casos obligatorios y añadir la comprobación de GET /reserva."
* **Ajuda rebuda:** L'agent ha creat `ReservaActualitzada`, `EnviaCorreuReservaActualitzada`, `AvisReservaActualitzada`, la vista `emails/reserva-actualitzada.blade.php`, ha afegit `->name('reserva.store')` a `web.php` i ha creat `ReservaCorreuTest.php` més `test_pot_veure_formulari_reserva()`.
* **Què he acceptat i què he descartat:** He acceptat l'auto-descobriment del listener per tipus de paràmetre a `handle()` i usar `loadMissing(['user', 'servei'])` abans de renderitzar el correu. S'han descartat cues i SMTP real perquè queden fora d'abast d'R3M6.
* **Com ho he comprovat:** Executant `./vendor/bin/sail artisan event:list` (confirmant l'enllaç Event → Listener) i `./vendor/bin/sail test` amb 20 tests passats i 69 assercions en verd.