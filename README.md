# Centre de Biomecànica Ciclista — R1M2

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R1M2 — Entorn executable, landing inicial i tancament de R1 |
| Què he fet | He configurat l'entorn amb Docker (Apache, PHP, MySQL) i he creat una landing inicial navegable servida pel backend. |
| Com provar-ho | Arrancar Docker Compose i obrir `http://localhost:8115` per comprovar la web. |
| Evidències principals | Codi a `src/`, [AI log](docs/ai-log.md), i [Ampliació 9-10](docs/r1-ampliacio.md). |

## Com executar-lo

Des de l'arrel del projecte, assegura't de tindre els ports lliures i executa:

bash
docker compose up -d


| Servei | Funció | Accés |
|---|---|---|
| **web** | Apache executa PHP i servix la web | [http://localhost:8115/](http://localhost:8115/) |
| **db** | Base de dades MySQL | Interna (xarxa Docker) |
| **phpmyadmin**| Gestió visual de la BD | [http://localhost:8215/](http://localhost:8215/) |

Per parar els serveis: `docker compose down`

## Com verificar-lo

1. Obri [http://localhost:8115/](http://localhost:8115/) al navegador.
2. Veuràs la landing principal adaptada a la temàtica ciclista.
3. **Prova de backend:** Al requadre inferior verd, l'hora exacta (`date('H:i:s')`) es calcula dinàmicament en el servidor PHP abans de retornar l'HTML.
4. Navega a "Els nostres serveis" per comprovar l'estructura de rutes.

## Decisions tècniques i traçabilitat

- **Decisió:** Confirmem l'ús de PHP base i Apache en Docker.
- **Motiu:** Disposar d'un entorn reproduïble ràpidament. L'ús de `volumes` al `docker-compose.yml` ens permet veure els canvis en directe sense reconstruir imatges.
- S'ha deixat MySQL preparat (encara sense dades) per a quan implementem el formulari i la persistència en R2.

## Ampliació 9→10
S'ha desenvolupat una segona ruta funcional i navegable. Els detalls estan a [docs/r1-ampliacio.md](docs/r1-ampliacio.md).

## Registre d'ús d'IA

Registrat a [docs/ai-log.md](docs/ai-log.md). Usada estrictament per generar maquetació visual (CSS) i consultar directrius de Docker, sense delegar lògica de servidor avaluable.

## Pròxim pas

En R2 començarem a implementar el formulari per capturar dades de reserva i validar-les al backend.