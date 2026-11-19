# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r3-s03-primer-cas-us-complet`
- Commit avaluat: `cc0007757aaec32d1c8f2473ffbd0a5eeb3fe694`
- Motor: `openai`
- Nota provisional: **7.7/10**
- Suma de dimensions: **7.7/10**
- Confiança: **0.74**
- Requereix revisió docent: **Sí**

## Feedback

### Resultat provisional: 7,7/10

El lliurament documenta un flux R3M3 complet i aporta captures, registre de proves, traçabilitat i un AI log específic. La puntuació no és més alta perquè el payload no permet revisar els fitxers Laravel que sustenten el flux principal, i la no-modificació de la BBDD en el cas invàlid només queda declarada en el log. Cal una revisió docent del codi actiu i, si és possible, una prova amb estat de la BBDD abans i després.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 3.8/5 | README, verificacio.txt i les captures descriuen un flux server-rendered amb formulari, validació, CSRF, dades de BBDD, resposta visible i persistència; però els fitxers Laravel de ruta, controlador, model i vista citats no han quedat inspeccionables en el payload. |
| verification | 0.7/1 | Hi ha un registre concret de dos tests Feature passats i captures dels casos positiu i invàlid, però no s'ha pogut revisar l'executable ReservaTest.php ni confirmar directament la comparació de la BBDD abans i després del cas invàlid. |
| traceability | 0.5/0.5 | La seqüència de quatre commits actius separa orientació, rutes/controlador, formulari/proves i documentació final, amb dates i missatges útils. |
| documentation | 0.9/1 | README.md identifica R3M3, explica l'herència de R2, l'execució, les dades, els errors i enllaça verificacio.txt i l'AI log; resta una xicoteta reserva perquè part de la documentació descriu fitxers que no s'han pogut inspeccionar. |
| ai_usage | 0.5/0.5 | docs/ai-log.md registra la ferramenta, la pregunta, l'ajuda rebuda, les decisions acceptades o ajornades i la comprovació pròpia del flux. |
| code_quality | 1.3/2 | En el codi PHP inspeccionable hi ha separació entre reserva.php, ReservaService.php, ReservaRepository.php i Database.php; tanmateix, el nucli Laravel de R3M3 no ha quedat disponible per verificar les responsabilitats que afirma el README. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA8 | 7.7/10 | RA8.d, RA8.e, RA8.g | Les evidències mostren una integració documentada de petició, validació, persistència, resposta i proves, però cal revisió docent per confirmar el codi Laravel i la prova directa dels efectes sobre la BBDD. |

## Punts forts

- El README està clarament adaptat al microrepte R3M3 i localitza les evidències principals.
- La traçabilitat mostra una evolució coherent des de les rutes i el controlador fins al formulari, les proves i el tancament documental.
- Es documenten CSRF, retenció de valors, errors visibles, redirecció i persistència.
- El registre d'IA és específic del microrepte i explica què s'ha comprovat.

## Millores recomanades

- No s'han pogut inspeccionar en el payload els fitxers Laravel citats: r3/routes/web.php, ReservaController.php, les vistes Blade i ReservaTest.php.
- La prova aportada declara el cas invàlid, però no mostra de manera directa una consulta o recompte de BBDD abans i després per demostrar que no hi ha efectes parcials.
- La documentació actual descriu Laravel mentre els fitxers PHP inspeccionables corresponen a una arquitectura anterior; cal confirmar quina versió és la que es lliura en el commit corregit.

## Com millorar les bones pràctiques de programació

- **Prioritat alta — src/reserva.php: bloc de processament POST i renderització HTML:** El fitxer combina control d'accés, lectura de la petició, gestió de sessió, instanciació de serveis i tota la presentació HTML. Mantindre el controlador o punt d'entrada limitat a rebre la petició i delegar; traslladar la construcció de dependències i la presentació a capes o plantilles separades.
- **Prioritat mitjana — src/clase/ReservaService.php: mètode processar:** El mètode valida camps, processa fitxers, calcula l'estat, persisteix i compensa l'arxiu si falla la BBDD. Separar la validació de la reserva i la gestió de fitxers en serveis menuts o objectes de validació, deixant processar centrat en coordinar el cas d'ús.
- **Prioritat mitjana — src/clase/Database.php: RuntimeException amb $e->getMessage():** L'error de connexió incorpora directament el missatge de l'excepció de PDO, que pot exposar informació interna en un entorn visible. Registrar el detall tècnic en logs i retornar a l'usuari un missatge genèric de connexió o persistència fallida.

## Bloquejos detectats

- Revisar docentment els fitxers Laravel del flux actiu, perquè no han quedat inspeccionables en el payload.
- Confirmar amb una prova reproduïble que l'entrada invàlida no crea cap registre ni produeix modificacions parcials en la BBDD.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
