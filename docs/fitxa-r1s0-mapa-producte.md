# R1S0. Fitxa inicial del producte

## 1. Dades bàsiques
**Nom i cognoms:** Carlos Teruel Sempere  
**Data:** 10/09/2026  
**Parella de contrast tècnic:** Francesc Colomina

## 2. Primer mapa del producte
* **Producte:** Un sistema de reserves per a recursos, espais o material de l'institut.
* **Usuari principal:** Alumnes o professors que necessiten assegurar la disponibilitat d'un recurs.
* **Necessitat real:** Evitar conflictes d'ús, solapaments d'horaris i tindre control de qui té cada material.
* **Primera acció útil:** Consultar la disponibilitat i crear una nova sol·licitud de reserva per a una franja concreta.
* **Dades mínimes:** Recurs a reservar, data, hora d'inici, hora de finalització i usuari.
* **Resposta del backend:** Confirmació de la reserva amb l'estat "confirmat" o "pendent" (HTTP 201).
* **Error visible:** Missatge d'error indicant que la franja horària ja està ocupada o no està disponible (HTTP 409).
* **Dubte o risc inicial:** Com programar la validació a la base de dades perquè no es solapen dues reserves fetes al mateix temps, i com gestionar els tokens de cancel·lació.

## 3. Recorregut mínim
* **L’usuari vol:** Reservar un portàtil o una sala d'estudi per a demà de 10:00 a 12:00.
* **Introduïx o envia:** El recurs desitjat i la franja horària a través d'un formulari.
* **El servidor comprova o processa:** Que el recurs existix i no té cap altra reserva confirmada en eixes hores.
* **El sistema respon:** "Reserva confirmada" (i un possible token/enllaç per cancel·lar-la després).

## 4. Preparació per a R1S1
- [x] Puc explicar el meu producte en una frase concreta.
- [x] He identificat un usuari principal.
- [x] La primera acció és útil i es podrà provar.
- [x] He anotat les dades mínimes que necessita.
- [x] He pensat una resposta correcta i un possible error.
- [x] He escrit almenys un dubte o risc real.
- [x] Tinc el compte de GitHub operatiu per acceptar la invitació en R1S1.
- [x] Sé que les evidències aniran al repositori individual, no al repositori base.
- [x] Sé quan hauré de registrar una ajuda rellevant d’IA en docs/ai-log.md.

## 5. Contrast final de dos minuts
* **Pregunta que m’ha fet Francesc:** Què passa si algú fa una reserva i finalment no utilitza el recurs?
* **Punt que he aclarit o que queda pendent:** Queda pendent si l'usuari podrà cancel·lar la reserva amb un token o si l'administrador haurà d'alliberar-la manualment.
* **Decisió que mantinc o ajuste:** Mantinc la idea, però m'asseguraré de treballar bé els estats de la reserva (Pendent, Confirmada, Cancel·lada).

## Resultat que portes a R1S1
Vull construir **un sistema de reserves** per a **alumnes i professors**. La primera acció útil serà **crear una reserva**. El servidor rebrà **el recurs i la franja horària** i respondrà **amb la confirmació si està disponible**.