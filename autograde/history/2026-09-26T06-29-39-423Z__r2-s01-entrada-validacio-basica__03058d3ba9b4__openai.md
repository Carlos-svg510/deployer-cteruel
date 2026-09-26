# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s01-entrada-validacio-basica`
- Commit avaluat: `03058d3ba9b4c25421db3eaa2e8a77a87c1d4372`
- Motor: `openai`
- Nota provisional: **8.4/10**
- Suma de dimensions: **8.4/10**
- Confiança: **0.86**
- Requereix revisió docent: **Sí**

## Feedback

**Valoració provisional: 8,4/10.** El nucli de R2M1 està ben resolt: `src/reserva.php` rep el POST, tracta camps absents amb `??`, valida el servei contra una llista permesa, mostra errors condicionals i escapa les dades que pinta. `README.md` i `evidence/r2m1/verificacio.txt` documenten proves correctes, incorrectes i manipulació del select.\n\nCal revisió docent perquè `docker-compose.yml` conté credencials literals en el repositori i perquè les captures estan presents però no inspeccionades. Abans de tancar l'entrega, retireu les credencials i valoreu validar també estrictament el valor del checkbox.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 3.35/3.5 | Verificat en src/reserva.php i src/index.php: hi ha una reserva connectada amb la navegació, camp de text, select, checkbox i enviament POST a PHP amb lectura de $_POST. |
| verification | 1.65/2 | evidence/r2m1/verificacio.txt descriu casos buit, checkbox absent, opció manipulada i cas correcte; les captures error-buit.png i reserva-ok.png estan presents però no inspeccionades. |
| traceability | 0.7/1 | El commit dac41bd879efbe3507cba1f26aa5bd38dd7391e6 associa codi, README, evidències i registre d'IA; hi ha un segon commit actiu posterior, però és d'autocorrecció i no aporta canvis del formulari. |
| documentation | 1.4/1.5 | README.md identifica R2M1, explica l'execució i documenta passos per a casos correctes, buits, checkbox absent i select manipulat, amb enllaç a evidence/r2m1/verificacio.txt. |
| ai_usage | 0.5/0.5 | docs/ai-log.md registra la consulta de R2M1, què es va acceptar o descartar, decisions pròpies i comprovacions realitzades. |
| code_quality | 0.8/1.5 | src/reserva.php usa ?? per als camps absents, in_array() per al select, condicions de servidor i htmlspecialchars() en les eixides observables; es detecten credencials literals en docker-compose.yml i el checkbox només comprova presència. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA2 | 8.4/10 | RA2.a, RA2.b, RA2.c, RA2.d | El nucli de recepció i validació bàsica queda verificat en src/reserva.php, amb documentació i registre de proves vinculats a R2M1; queda pendent revisar les captures i corregir les credencials literals de docker-compose.yml. |

## Punts forts

- Formulari de reserva contextualitzat amb una acció real del producte i accessible des de la navegació de src/index.php.
- Validació en servidor clara amb lectura defensiva, rebuig de valors de select no permesos i errors visibles.
- README.md i evidence/r2m1/verificacio.txt permeten reproduir casos incorrectes i el cas correcte.
- Registre d'IA específic de R2M1 amb explicació de decisions i comprovacions.

## Millores recomanades

- Les captures evidence/r2m1/error-buit.png i evidence/r2m1/reserva-ok.png estan presents però no han pogut ser inspeccionades en este payload.
- docker-compose.yml conté MYSQL_ROOT_PASSWORD i MYSQL_PASSWORD literals en el repositori; cal retirar-les o substituir-les per secrets o variables d'entorn abans de la validació docent.
- La traçabilitat del codi avaluable queda concentrada principalment en un únic commit de funcionalitat.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — docker-compose.yml:10-13:** La configuració inclou les credencials literals root/root i password_practiques dins del repositori. Substituir les contrasenyes per variables d'entorn i mantindre només valors d'exemple no sensibles en un fitxer .env.example.
- **Prioritat mitjana — src/reserva.php:8-17:** El checkbox es considera vàlid amb qualsevol valor present perquè només es comprova que $accepta_condicions no siga null. Llegir-lo defensivament amb un valor esperat, per exemple comprovar estrictament que siga 'acceptat', i rebutjar valors manipulats.

## Bloquejos detectats

- Credencials de base de dades literals detectades en docker-compose.yml; requereix revisió docent i correcció abans de validar definitivament.
- Les captures de prova estan presents però no inspeccionades.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
