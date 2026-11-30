# Registre d’ús d’IA

Consulta la [guia d’ús i emplenament](guia-ia.md).

Conserva les entrades anteriors i registra només les consultes rellevants. Fes
una entrada breu per cada objectiu, encara que la conversa haja necessitat
diverses preguntes. Conserva cada pregunta de l’alumne literalment i en el
mateix ordre, sense corregir-la, resumir-la ni parafrasejar-la. Resumeix només
l’ajuda rebuda i la resta de camps. No copies respostes completes ni fragments
grans de codi.

Si no has usat IA en un microrepte que demana el registre, escriu «No he
utilitzat IA en R?M?» i indica les fonts consultades, si n’hi ha.

## R?M?

## El meu registre

### Consulta — R1M1 — Diferència Client/Servidor
* **Data i ferramenta:** 10/09/2026, ChatGPT.
* **Dubte o objectiu:** Entendre exactament la frontera entre el que fa el client i el servidor abans d'omplir la fitxa.
* **Teoria o apunts consultats:** Apunts de R1M1 sobre Model d'execució.
* **Intent propi abans de preguntar:** Sabia que HTML anava al navegador i PHP al servidor, però no tenia clar on es feien les validacions de seguretat.
* **Pregunta principal literal:** "En una aplicación web de reserves, ¿la validacio de si una hora está lliure es fa en el client en JavaScript o en el servidor en PHP?"
* **Ajuda rebuda:** La IA em va explicar que la validació visual es pot fer al client (per a experiència d'usuari), però la validació real i segura s'ha de fer obligatòriament al servidor (Backend/PHP) consultant la base de dades per evitar hackejos o dobles reserves.
* **Què he acceptat i què he descartat:** He acceptat l'explicació teòrica perquè quadra amb els apunts. No he generat codi.
* **Què he decidit i implementat jo:** He redactat la fitxa d'exploració amb les meues paraules aplicant este concepte al meu sistema de reserves de biomecànica.
* **Com ho he comprovat:** Contrastant la resposta amb la secció "La frontera és important" de la teoria del curs.
* **Què puc explicar o modificar sense IA:** Puc explicar perfectament per què mai hem de fiar-nos només de la validació del navegador.
* **Dubtes pendents:** Cap sobre este concepte teòric.

### Consulta — R2M1 — Validació en Servidor
* **Data i ferramenta:** 24/09/2026, Gemini.
* **Dubte o objectiu:** Com llegir un checkbox de forma defensiva si l'usuari no el marca i com assegurar que l'opció del `select` no és manipulada.
* **Teoria o apunts consultats:** Apunts de R2M1 sobre recepció defensiva de dades i validació en servidor.
* **Intent propi abans de preguntar:** Sabia que les dades viatgen per `$_POST`, però en enviar el formulari sense marcar el checkbox em saltava un avís de clau no definida en PHP, i volia blindar el desplegable per evitar atacs manipulant l'HTML.
* **Pregunta principal literal:** "Com puc llegir un checkbox en PHP sense que done error si no està marcat i com valide que una opció d'un select no ha sigut canviada des del navegador per a una reserva de biomecànica?"
* **Ajuda rebuda:** Gemini m'ha explicat l'ús de l'operador `??` (Null coalescing) per a assignar un valor per defecte si el camp no viatja, i la funció `in_array()` per verificar que l'opció triada pertany estrictament a la llista de valors permesos del servidor.
* **Què he acceptat i què he descartat:** He acceptat els mètodes de validació defensiva (`??` i `in_array`). He descartat implementar un array acumulant tots els errors simultanis, ja que la rúbrica de R2M1 demana només una validació bàsica simple amb error visible.
* **Què he decidit i implementat jo:** He dissenyat el formulari HTML complet, he adaptat les regles i els missatges d'error al meu domini (centre de ciclisme), i he fet la integració visual de la resposta d'èxit o error.
* **Com ho he comprovat:** He enviat el formulari buit, he desmarcat el checkbox, i he canviat el valor del select a "prova_falsa" usant l'inspector del navegador. En tots els casos el servidor ha bloquejat l'enviament mostrant l'error correcte.
* **Què puc explicar o modificar sense IA:** Puc justificar per què un *checkbox* no marcat no viatja en `$_POST` i la importància vital de no fiar-se mai dels valors `value` que envia l'HTML del client.
* **Dubtes pendents:** Cap per ara.

### Consulta — R2M2 — Reintent i Pujada de Fitxers
* **Data i ferramenta:** 28/09/2026, Gemini.
* **Dubte o objectiu:** Com mantindre les dades al formulari si hi ha un error de validació i com validar l'extensió d'un fitxer adjunt de forma segura.
* **Teoria o apunts consultats:** Apunts de R2M2 sobre reintent, value, selected i checked, i teoria de `$_FILES`.
* **Intent propi abans de preguntar:** Intentava tornar a imprimir el `$_POST` directament a l'HTML, però vaig adonar-me que necessitava el `htmlspecialchars` i l'operador ternari per als desplegables.
* **Pregunta principal literal:** "Com faig per conservar les dades del formulari si l'usuari s'equivoca, i com afegisc la pujada d'una foto de la bicicleta validant que siga format imatge i ocupe poc?"
* **Ajuda rebuda:** Gemini m'ha explicat l'ús d'operadors ternaris (`$var === 'opcio' ? 'selected' : ''`) dins l'HTML per repoblar. M'ha recordat l'atribut `enctype="multipart/form-data"` i les funcions `pathinfo()` i `move_uploaded_file()`.
* **Què he acceptat i què he descartat:** He acceptat la lògica de comprovació d'extensions i mides al servidor. He decidit dissenyar personalment el requadre de confirmació final ("ticket") amb les meues pròpies variables.
* **Com ho he comprovat:** He forçat un error pujant un document pesat per veure com el camp "Nom" es mantenia escrit. Després he enviat un cas vàlid per comprovar que apareixia el resum d'èxit.
* **Què puc explicar o modificar sense IA:** Puc justificar per què s'usa `checked` i no `value` en una casella de selecció, i on es guarden temporalment els fitxers abans de moure'ls amb PHP.
* **Dubtes pendents:** Cap per ara.

### Consulta — R2M3 — Taules de Decisions i Lògica Separada
* **Data i ferramenta:** 01/10/2026, Gemini.
* **Dubte o objectiu:** Com dissenyar una taula de decisions amb arrays per no tindre un bloc llarguíssim d'IFs dins del formulari.
* **Teoria o apunts consultats:** Apunts de R2M3 sobre funcions i fitxers separats amb `require_once`.
* **Intent propi abans de preguntar:** Tenia la intenció d'afegir condicions directament dins de `reserva.php` i assignar manualment strings per a durada i consells.
* **Pregunta principal literal:** "Com puc organitzar els temps i les recomanacions de cada servei en un array en un altre fitxer PHP que no siga el HTML de reserva?"
* **Ajuda rebuda:** Gemini m'ha mostrat l'ús d'un array associatiu multidimensional (taula de decisions) exportat a través d'una funció externa.
* **Què he acceptat i què he descartat:** He acceptat separar-ho a `src/regles.php`. He adaptat exclusivament les dades i normes del meu projecte ciclista (temps i estats de prioritat).
* **Com ho he comprovat:** Importat amb `require_once` a `reserva.php`, cridant la funció en el moment de generar el resum d'èxit. Les captures del canvi d'estat estan documentades.
* **Què puc explicar o modificar sense IA:** Tinc clar com modificar la taula de decisions afegint nous serveis al diccionari de `regles.php` sense haver de tocar gens de codi HTML o de validació d'errors.
# Registre d’ús d’IA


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

# Registre d’ús d’IA
Consulta la [guia d’ús i emplenament](guia-ia.md). 
L'històric s'arxiva a `docs/ai-log-history.md`.

### Consulta — R2M8 — POO, Composer i PHPUnit
* **Data i ferramenta:** 26/10/2026, Gemini.
* **Dubte o objectiu:** Com encapsular una regla de negoci en una classe PHP, connectar-la a Composer i fer-li un test unitari.
* **Teoria o apunts consultats:** Estàndard PSR-4 per autoloading, creació de classes pures i asercions amb PHPUnit.
* **Intent propi abans de preguntar:** Tenia la funció `calcularEstatReserva` mesclada amb altres funcions procedurals a `regles.php`.
* **Pregunta principal literal:** "Com faig que composer.json carregue automàticament la meua nova classe ReglaEstatReserva sense usar require_once, i com li passe un test amb PHPUnit?"
* **Ajuda rebuda:** Gemini m'ha mostrat com estructurar l'espai de noms (`namespace App;`) i afegir el bloc `autoload` al `composer.json`. També m'ha donat l'estructura d'un arxiu de test heretant de `TestCase` per provar els tres escenaris possibles de la classe.
* **Què he acceptat i què he descartat:** He implementat la classe pura (sense globals ni HTML). He descartat fer un MVC complet o passar l'accés a dades a objectes per mantenir-me estrictament als límits del microrepte.
* **Com ho he comprovat:** Llançant `./vendor/bin/phpunit` i comprovant l'OK verd de les 3 asercions, a més d'entrar a la web per comprovar que la reserva continua funcionant (no regressió).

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


### Consulta — R3M1 — Arrencada del nou projecte
* **Data i ferramenta:** 09/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com crear el primer flux de Laravel (Ruta -> Controlador -> Servei -> Vista) per entendre l'arquitectura MVC i preparar el healthcheck del R3M1.
* **Teoria o apunts consultats:** Apunts de R3 sobre el recorregut d'una petició a Laravel i la separació de responsabilitats.
* **Intent propi abans de preguntar:** Tenia Laravel instal·lat a la carpeta `r3/` però no tenia clar on col·locar la lògica de negoci (Servei) separada del Controlador.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel y educador. El objetivo es configurar la ruta de healthcheck / demostración del recorrido... (Prompt complet per crear RecorregutController, Service i Blade amb comentaris fàcils per a examen oral)".
* **Ajuda rebuda:** L'agent ha generat els fitxers a les carpetes correctes de l'arquitectura de Laravel (`app/Http/Controllers`, `app/Services`, `resources/views`, `routes/web.php`) i ha comentat el codi de forma didàctica.
* **Què he acceptat i què he descartat:** He acceptat l'estructura generada perquè compleix exactament amb el patró d'enrutament demanat als apunts del professor.
* **Com ho he comprovat:** Obrint la ruta `http://localhost/recorregut` amb Docker Sail encès i verificant que els paràmetres arriben a la vista.

### Consulta — R3M2 — Migracions, Seeders i Eloquent
* **Data i ferramenta:** 12/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com modelar la persistència a Laravel (Migracions i Models) i poblar la base de dades automàticament sense usar PhpMyAdmin manualment.
* **Teoria o apunts consultats:** Apunts R3M2 sobre "Arrays vs BBDD real" i l'ús de `migrate:fresh --seed`.
* **Intent propi abans de preguntar:** Tenia clar l'esquema relacional (Usuari té Reserves, Servei té Reserves), però desconeixia la sintaxi exacta per definir els `hasMany` i `belongsTo` als models.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel... Crea los Modelos y Migraciones para el microreto R3M2 (Servei, Reserva, User)... Crea los Seeders y un controlador de lectura..."
* **Ajuda rebuda:** L'agent ha generat les migracions i models respectant les relacions d'Eloquent, ha creat els Seeders per introduir usuaris i reserves falses, i ha muntat el controlador per demostrar la lectura. Ha afegit comentaris didàctics per facilitar l'estudi.
* **Què he acceptat i què he descartat:** He acceptat l'esquema de dades perquè encaixa perfectament amb el domini del meu projecte biomecànic.
* **Com ho he comprovat:** Llançant `sail artisan migrate:fresh --seed` a la terminal i visitant la ruta `/historial-demo` per veure les dades renderitzades.

### Consulta — R3M3 — Primer cas d'ús complet (End-to-End a Laravel)
* **Data i ferramenta:** 13/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com migrar el formulari de reserves de R2 a Laravel, implementant un flux MVC complet (Ruta -> Controlador de formulari i validació -> BBDD -> Redirecció i Missatge Flash).
* **Teoria o apunts consultats:** Apunts MT09 "On pose la lògica", que delimita què fa el controlador (rebre, validar format, delegar a model/servei).
* **Intent propi abans de preguntar:** Tenia els models i les taules (Servei, Reserva) creades en el R3M2, però no sabia com emprar la variable `$request->validate()` per estalviar els 'ifs' manuals de validació.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel... Migrar la lógica de crear una reserva... Crea el controlador ReservaController. Crea los métodos create y store... (Instruccions dividides en 2 blocs per a Rutes/Controlador i posteriorment per a Vistes Blade, amb comentaris explicatius curts)".
* **Ajuda rebuda:** L'agent ha construït el `ReservaController` amb validacions de Laravel (incloent-hi la verificació contra la BBDD `exists:serveis,id`), ha inserit la reserva a través d'Eloquent i ha creat la plantilla Blade amb la directiva `@csrf` i la gestió d'errors (`@error`). Totes les línies han sigut comentades en valenciano de manera didàctica per facilitar la defensa oral.
* **Què he acceptat i què he descartat:** S'ha acceptat l'ús d'un `user_id` forçat (hardcoded a 1) per al mètode `store`, descartant temporalment l'autenticació real perquè això s'abordarà al microrepte R3M5. S'ha descartat pujar el fitxer adjunt fins tenir tancat el flux net sense arxius, seguint les directrius d'orientació del professorat.
* **Com ho he comprovat:** Forçant l'enviament de dades buides per verificar els errors de retorn al formulari, i cursant una reserva d'èxit per comprovar l'aparició en l'historial amb missatge flash.

### Consulta — R3M4 — Components Blade, PATCH, DELETE i proves de manteniment
* **Data i ferramenta:** 19/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com crear un component Blade anònim reutilitzable en dues vistes, implementar les operacions `PATCH` i `DELETE` amb `@method` i `@csrf`, aplicar una regla que impedisca esborrar reserves confirmades i cobrir-ho amb proves Feature.
* **Teoria o apunts consultats:** Guia d'R3M4 sobre mètodes HTTP (`PATCH` vs `PUT`, `DELETE`), components Blade i proves de regressió.
* **Intent propi abans de preguntar:** Tenia clara la diferència entre editar un estat (`PATCH`) i esborrar un registre (`DELETE`), però necessitava la sintaxi exacta de `@props` als components Blade i del *Route Model Binding* per al 404 automàtic.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel... Implementar un componente Blade reutilizable, actualización con PATCH y eliminación controlada con DELETE sobre el recurso Reserva... Crear los tests Feature para R3M4 y reforzar la comprobación de BBDD de R3M3."
* **Ajuda rebuda:** L'agent ha creat el component `estat-badge.blade.php`, els mètodes `edit`, `update` i `destroy` a `ReservaController`, la vista `reserva-editar.blade.php`, els enllaços a `historial-demo.blade.php` i els tests `ReservaMantenimentTest.php`, tot amb comentaris curts en valencià.
* **Què he acceptat i què he descartat:** He acceptat usar `PATCH` (actualització parcial de servei i estat) i no `PUT` (substitució completa), i mantindre l'operació sense transacció artificial perquè només modifica una sola fila.
* **Com ho he comprovat:** Executant `./vendor/bin/sail test` (tots els tests de R3M3 i R3M4 en verd) i provant manualment al navegador `http://localhost:8080/historial-demo`.

### Consulta — R3M6 — Esdeveniments, Listener, Mailable i proves amb Mail::fake()
* **Data i ferramenta:** 26/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com emetre un esdeveniment de domini (`ReservaActualitzada`) en actualitzar una reserva, connectar un listener (`EnviaCorreuReservaActualitzada`) que envie un Mailable amb dades reals del domini i provar els tres casos obligatoris (èxit, error i 403) amb `Mail::fake()`.
* **Teoria o apunts consultats:** Orientació tècnica d'R3M6 sobre Events, Listeners, Mailables, `event:list` i `Mail::fake()`.
* **Intent propi abans de preguntar:** Tenia clar que l'esdeveniment havia d'anar a `ReservaController@update` després de guardar a BBDD, però necessitava estructurar el Mailable (`envelope()` i `content()`) i les assercions de `Mail::fake()` per al destinatari i recompte.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel... Arreglar el nombre de ruta de R3M5 e implementar un evento de dominio, un listener y un correo Mailable al actualizar una reserva... Crear los tests Feature de R3M6 con Mail::fake() para los 3 casos obligatorios y añadir la comprobación de GET /reserva."
* **Ajuda rebuda:** L'agent ha creat `ReservaActualitzada`, `EnviaCorreuReservaActualitzada`, `AvisReservaActualitzada`, la vista `emails/reserva-actualitzada.blade.php`, ha afegit `->name('reserva.store')` a `web.php` i ha creat `ReservaCorreuTest.php` més `test_pot_veure_formulari_reserva()`.
* **Què he acceptat i què he descartat:** He acceptat l'auto-descobriment del listener per tipus de paràmetre a `handle()` i usar `loadMissing(['user', 'servei'])` abans de renderitzar el correu. S'han descartat cues i SMTP real perquè queden fora d'abast d'R3M6.
* **Com ho he comprovat:** Executant `./vendor/bin/sail artisan event:list` (confirmant l'enllaç Event → Listener) i `./vendor/bin/sail test` amb 20 tests passats i 69 assercions en verd.

### Consulta — R3M7 — Localització (ca/es), proves d'idioma i tancament tècnic
* **Data i ferramenta:** 30/11/2026, Antigravity (Agent IA).
* **Dubte o objectiu:** Com localitzar el flux de creació de reserva (`GET /reserva` i `POST /reserva`) en valencià (`ca`) i castellà (`es`) usant els catàlegs natius de Laravel (`lang/`), i comprovar en un test executable tant els missatges d'error/èxit com l'estat de la BBDD en ambdós idiomes.
* **Teoria o apunts consultats:** Enunciat i guia d'avaluació d'R3M7 (localització en dos idiomes, regressió des de còpia neta i tancament tècnic).
* **Intent propi abans de preguntar:** Tenia el flux d'alta tancat i autenticat, però necessitava crear la carpeta `lang/` amb les claus equivalents en `ca` i `es` i passar els missatges personalitzats al segon paràmetre de `$request->validate()`.
* **Pregunta principal literal:** "Actúa como un desarrollador experto en Laravel... Localizar el flujo de creación de reserva (GET /reserva y POST /reserva) en dos idiomas: valenciano (ca) y castellano (es)... Crear el test Feature de R3M7 que verifica el flujo localizado (título, botón, error de validación, confirmación de éxito y estado de la BBDD) en ambos idiomas."
* **Ajuda rebuda:** L'agent ha creat `lang/ca/reserves.php` i `lang/es/reserves.php`, ha substituït els textos fixos de `reserva.blade.php` i `ReservaController@store` per crides a `__('reserves....')`, ha actualitzat `APP_LOCALE=ca` a `r3/.env.example` i ha creat `ReservaLocalitzacioTest.php`.
* **Què he acceptat i què he descartat:** He acceptat traduir el flux de creació de reserva mantenint les mateixes 9 claus als dos catàlegs i descartant un selector visual d'idioma (opcional i fora del mínim obligatori).
* **Com ho he comprovat:** Executant `./vendor/bin/sail artisan migrate:fresh --seed` i `./vendor/bin/sail test` amb 22 tests passats (89 assercions) en verd, incloent els dos idiomes i tota la regressió d'R3.