# R1S0. Fitxa inicial del producte

## 1. Dades bàsiques
**Nom i cognoms:** Carlos Teruel Sempere  
**Data:** 10/09/2026  
**Parella de contrast tècnic:** Francesc Colomina

## 2. Primer mapa del producte
* **Producte:** Un sistema de reserves per a un centre de rendiment ciclista (estudis biomecànics i fisioteràpia esportiva).
* **Usuari principal:** Esportistes que necessiten reservar una sessió per ajustar la bicicleta o descarregar musculatura.
* **Necessitat real:** Gestionar l'agenda dels especialistes i evitar solapaments a les sales de valoració.
* **Primera acció útil:** Consultar els serveis disponibles i crear una reserva per a una data i hora concretes.
* **Dades mínimes:** Servei sol·licitat (ex: estudi biomecànic), data, hora i dades del client.
* **Resposta del backend:** Confirmació de la reserva amb l'estat "pendent" o "confirmada" (HTTP 201).
* **Error visible:** Missatge d'error indicant que la franja horària o l'especialista ja estan ocupats (HTTP 409).
* **Dubte o risc inicial:** Com gestionar correctament la validació de les franges horàries a la base de dades perquè no es solapen dues reserves.

## 3. Recorregut mínim
* **L’usuari vol:** Reservar un estudi biomecànic per a la setmana que ve.
* **Introduïx o envia:** El servei, el dia i la franja horària a través d'un formulari.
* **El servidor comprova o processa:** Que la sala i l'especialista estan lliures en eixa franja exacta.
* **El sistema respon:** "Reserva confirmada correctament per al dia X a les Y hores".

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
* **Pregunta que m’ha fet Francesc:** Què passa si algú fa una reserva i finalment no es presenta?
* **Punt que he aclarit o que queda pendent:** Queda pendent si l'usuari podrà cancel·lar la reserva amb un token des del seu correu perquè el buit quede lliure per a un altre ciclista.
* **Decisió que mantinc o ajuste:** Mantinc la idea central, però afegiré un sistema d'estats per a la reserva (Pendent, Confirmada, Cancel·lada).

## Resultat que portes a R1S1
Vull construir **un sistema de reserves** per a **un centre de biomecànica**. La primera acció útil serà **crear una reserva d'un servei**. El servidor rebrà **el servei i la franja horària** i respondrà **amb la confirmació si està disponible**.