# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s04-estat-sessio-cookies`
- Commit avaluat: `0398c35e92bd4bde1f896bdcd706857319ae637d`
- Motor: `openai`
- Nota provisional: **9.25/10**
- Suma de dimensions: **9.25/10**
- Confiança: **0.88**
- Requereix revisió docent: **Sí**

## Feedback

**Resultat provisional: 9,25/10.** El codi implementa el nucli de R2M4: esborrany temporal en sessió, cookie funcional no sensible, lectura prudent de `HTTP_USER_AGENT`, bootstrap amb ruta estable i invalidació. La principal reserva és que la verificació és manual i declarada, sense tests executables ni captures, i el README descriu un pas sense enviament que no concorda amb el codi: la sessió es guarda en el POST. Cal confirmació docent del flux executat.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 5/5 | Verificat en codi: src/reserva.php guarda l'esborrany en $_SESSION i el recupera en una petició posterior, invalida amb unset(), llig HTTP_USER_AGENT i crea una cookie funcional; src/bootstrap.php defineix BASE_PATH i fa require_once estable. |
| verification | 0.75/1 | evidence/r2m4/verificacio.txt descriu recuperació, invalidació i lectura posterior de la cookie, però no hi ha test executable ni captures actives i l'execució real no s'ha pogut comprovar. |
| traceability | 0.5/0.5 | Hi ha tres commits actius útils i descriptius per a R2M4, amb canvis separats de bootstrap, implementació i documentació/evidència. |
| documentation | 0.75/1 | README.md i evidence/r2m4/verificacio.txt expliquen la sessió, la cookie, la neteja i el flux client-servidor; tanmateix, el README indica provar la recuperació sense enviar el formulari, mentre que el codi només guarda la sessió en un POST. |
| ai_usage | 0.5/0.5 | docs/ai-log.md registra la consulta R2M4, l'ajuda acceptada, les decisions descartades i les comprovacions realitzades. |
| code_quality | 1.75/2 | El codi diferencia l'esborrany de sessió de la preferència en cookie, escapa la cookie en la sortida i centralitza la inclusió en bootstrap.php; queda marge perquè src/reserva.php combina processament i presentació i perquè la cookie llegida a src/index.php no es valida contra una llista de valors esperats. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA4 | 9.25/10 | RA4.a, RA4.b, RA4.c | El nucli funcional d'estat temporal, sessió, cookie, context de petició, bootstrap i invalidació està verificat per codi i documentació del microrepte actiu, amb una reserva sobre la verificació executable i la discrepància del pas de prova del README. |

## Punts forts

- La sessió conserva un esborrany significatiu i el recupera en una petició posterior mitjançant $_SESSION['esborrany_reserva'].
- La cookie preferencia_servei és funcional, no sensible, observable en el client i es recupera des de src/index.php.
- src/bootstrap.php centralitza session_start(), BASE_PATH i require_once BASE_PATH . '/regles.php'.
- La invalidació modifica el comportament posterior amb unset($_SESSION['esborrany_reserva']) i redirecció.
- La traçabilitat de R2M4 inclou commits separats, README, evidència i registre d'IA.

## Millores recomanades

- La prova documentada del README diu que es pot recuperar l'esborrany sense enviar el formulari, però src/reserva.php només el guarda durant una petició POST amb error.
- No s'ha aportat un test executable ni captura activa; cal confirmar docentment l'execució real del flux i de la invalidació.
- La presentació HTML i el processament de la petició comparteixen responsabilitat principalment en src/reserva.php.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — src/reserva.php, bloc de processament POST i HTML de la mateixa pàgina:** El mateix fitxer gestiona lectura de la petició, validació, sessió, cookie i una part extensa de la presentació HTML. Extreure el tractament de POST i les operacions de sessió/cookie a funcions curtes o un mòdul de flux, deixant al fitxer de vista només la preparació de dades i la presentació.
- **Prioritat mitjana — src/index.php, $servei_recomanat = $_COOKIE['preferencia_servei'] ?? null:** La cookie és controlada pel client i es mostra directament després d'escapar-la, però no es comprova si el valor correspon a un servei conegut. Validar el valor contra una llista o funció compartida de serveis abans de mostrar la recomanació, i ignorar valors desconeguts.

## Bloquejos detectats

- Revisió docent necessària: no s'ha pogut executar el projecte ni verificar directament la recuperació entre peticions i l'efecte posterior de la invalidació.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
