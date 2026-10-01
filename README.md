# Centre de Biomecànica Ciclista — R2M3

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R2M3 — Lògica del flux i regles del projecte |
| Què he fet | He creat una llibreria pròpia (`src/regles.php`) cridada amb `require_once`. Utilitza una taula de decisions basada en arrays per assignar durada, consells i calcular un estat (Pendent/Confirmat) depenent de la prioritat del servei i la presència d'arxius adjunts. El disseny s'ha netejat centralitzant el CSS. |
| Com provar-ho | Arrancar Docker, anar a `http://localhost:8115/reserva.php`. Cursar un Estudi Biomecànic Complet (sense fitxer) per provocar la regla d'estat "Pendent". Cursar una Fisioteràpia per obtenir l'estat "Confirmat". |
| Evidències i fitxers a revisar | Lògica a `src/regles.php`, integració al formulari a `src/reserva.php`, estils a `src/style.css`, [AI log](docs/ai-log.md), i [Log de proves visuals](evidence/r2m3/verificacio.txt). |

## Com executar-lo

```bash
docker compose up -d
```

| Servei | Funció | Accés |
|---|---|---|
| **web** | Apache executa PHP i servix la web | http://localhost:8115/ |
| **db** | Base de dades MySQL | Interna (xarxa Docker) |
| **phpmyadmin** | Gestió visual de la BD | http://localhost:8215/ |

Per parar els serveis: `docker compose down`

## Com verificar-lo

Obri http://localhost:8115/reserva.php al navegador i realitza les següents comprovacions:

| Cas de prova | Acció / Entrada | Resultat esperat pel Servidor |
|---|---|---|
| **Regla de Prioritat (Estat Pendent)** | Triar "Estudi Biomecànic Complet" (que requerix alta prioritat) i no pujar fitxer. | La lògica a `regles.php` avalua el cas i força l'estat "Pendent de revisió (Manca adjuntar documentació prèvia)". |
| **Regla Normal (Estat Confirmat)** | Triar "Sessió de Fisioteràpia" o pujar un arxiu amb l'Estudi Complet. | La funció retorna l'estat "Confirmada automàticament" al ticket final. |

Tots els temps estimats i recomanacions s'extrauen de la taula de decisions vinculada al servei. Les evidències estan a la carpeta `evidence/r2m3/`.

## Decisions tècniques i traçabilitat

- **Separació Responsabilitats:** En lloc d'acumular blocs d'`if` en l'arxiu principal, la funció `obtenirInfoServei` actua com un diccionari que mapeja cada ID de servei amb les seues propietats.
- **Neteja d'Estils:** El CSS *inline* del formulari s'ha migrat a `src/style.css` proporcionant un disseny molt més polit i escalable per a pantalles d'ordinador.
- **MIME segur:** En els commits previs s'ha arreglat l'avís de `finfo_close` i implementat la comprovació directa de MIME en la pujada d'arxius, amb generació d'ID segur (`bin2hex`).

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. Consulta de teoria sobre taules de decisions amb arrays associatius en PHP i estructures de funcions tipades.

## Pròxim pas

En R2M4 aplicarem el concepte d'estat a la memòria del servidor (`$_SESSION`) o de client (`cookies`) per mantenir i passar informació d'un costat a l'altre del sistema sense que es perda al recarregar.