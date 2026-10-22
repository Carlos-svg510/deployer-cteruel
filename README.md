# Centre de Biomecànica Ciclista — R2M7

El sistema vol facilitar la reserva d'estudis biomecànics i fisioteràpia per a ciclistes.

## Microrepte actual

| Camp | Valor |
|---|---|
| Microrepte | R2M7 — Automatització del flux HTTP, depuració i checkpoint tècnic |
| Què he fet | He creat un script executable autònom (`tests/flux-r2.php`) que actua com un robot de proves. Realitza peticions cURL automàtiques a la nostra API, comprova respostes HTTP 401 i 200, extrau tokens automàticament i llança un error si alguna asserció falla, retornant codi d'eixida `1` (Error) o `0` (Èxit). |
| Com provar-ho | Tindre Docker obert i executar des de la terminal de l'arrel: `php tests/flux-r2.php`. El script correrà els tests. |
| Evidències i fitxers a revisar | Script a `tests/flux-r2.php`, [Log d'execució del test](evidence/r2m7/verificacio.txt), millores tècniques a `src/api/login.php` i `src/auth.php`, i [AI log actual](docs/ai-log.md). |

## Com executar-lo

```bash
docker compose up -d
```

| Servei | Funció | Accés |
|---|---|---|
| **web** | Apache executa PHP i servix l'API | http://localhost:8115/api/ |
| **db** | Base de dades MySQL | Interna (xarxa Docker) |

## Instruccions del Checkpoint de Tests

L'aplicació compta amb un test automatitzat d'integració a través de l'extensió cURL de PHP. S'han automatitzat els casos d'ús crítics de la mini API en una sola ordre.

**Prerequisit:**
S'ha de tindre instal·lat `php-cli` i `php-curl` al sistema host, o bé executar-ho des del contenidor:
```bash
php tests/flux-r2.php
```

**Comprovacions realitzades pel script:**
1. Accés sense autenticar a operació protegida (Denegat 401).
2. Login amb credencials incorrectes (Denegat 401).
3. Login amb credencials demo correctes (Sessió creada i retorn de Token).
4. Operació protegida amb eixa identitat (Permesa 200).
5. Reutilització d'un token invàlid o manipulat (Denegada 401).

Tota la sortida es troba guardada a `evidence/r2m7/verificacio.txt`.

## Decisions tècniques i traçabilitat

- **Eixida Estàndard CI:** El script ha sigut dissenyat pensant en entorns d'Integració Contínua (CI/CD). Si el test falla, empra `exit(1)` per detenir els processos. Si passa completament, allibera amb `exit(0)`.
- **Refactorització de Deute Tècnic (R2M6):** Atorgant resposta a les recomanacions docents, s'ha optimitzat `login.php` filtrant explícitament atacs de JSON invàlids i buits. S'ha protegit l'escriptura concurrent del fitxer amb `LOCK_EX`. S'ha netejat el controlador de la ruta protegida traslladant la cerca de tokens a una funció centralitzada a `auth.php`.

## Registre d'ús d'IA

Registrat a `docs/ai-log.md`. L'històric acumulat de consultes anteriors es manté a `docs/ai-log-history.md`.

## Pròxim pas

En R2M8 donarem un pas de professionalització del backend amb Programació Orientada a Objectes, encapsulant la lògica en la primera classe testejable autònoma per Composer.