# Autocorrecció provisional

- Repositori: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Alumne: `batoi-dwes-2026/microreptes-a-carlos-svg510`
- Grup: `2DAW-A`
- Autocorrecció: `r2-s03-logica-flux-regles-projecte`
- Commit avaluat: `ac32a48c0cf1496a23b73e2737d9e6170db9181f`
- Motor: `openai`
- Nota provisional: **8.8/10**
- Suma de dimensions: **8.8/10**
- Confiança: **0.86**
- Requereix revisió docent: **Sí**

## Feedback

**Valoració provisional: 8,8/10.** El nucli de R2M3 està ben resolt: hi ha una regla de domini basada en dades reals, una taula associativa útil, funcions en `src/regles.php`, importació amb `require_once` i dos resultats visibles documentats. La nota queda lleugerament limitada perquè les captures citades no s'han pogut inspeccionar i perquè la traçabilitat activa només mostra dos commits candidats. Cal confirmació docent del funcionament visual.

## Puntuació per dimensions

| Dimensió | Punts | Comentari |
|---|---:|---|
| functional_resolution | 4.6/5 | Verificat en src/reserva.php i src/regles.php: el formulari anterior arriba per POST, es valida, s'importa la llibreria amb require_once, es consulta la taula de serveis i calcularEstatReserva produeix estats diferents segons dades reals. |
| verification | 0.75/1 | README.md i evidence/r2m3/verificacio.txt documenten dos casos reproduïbles amb resultats diferents i el flux conserva la validació i el reintent; les captures citades estan presents però no inspeccionades en el payload. |
| traceability | 0.4/0.5 | Els commits 27470af8 i ac32a48c són candidats R2M3 i cobreixen la llibreria, la integració, la documentació i la verificació, encara que la seqüència és curta i concentra els canvis en 44 minuts. |
| documentation | 0.9/1 | README.md identifica R2M3, explica la regla, els fitxers implicats, l'import, les dades utilitzades i els dos casos; evidence/r2m3/verificacio.txt amplia els passos i resultats esperats. |
| ai_usage | 0.45/0.5 | docs/ai-log.md registra consultes relacionades amb R2M3, decisions acceptades o descartades i comprovacions pròpies; no es veu delegació del backend en el registre aportat. |
| code_quality | 1.7/2 | src/regles.php separa funcions amb responsabilitats recognoscibles i usa una taula associativa del domini; src/reserva.php l'integra amb dades POST reals i mostra el resultat al resum. La responsabilitat de validació, pujada i processament continua concentrada en un fitxer llarg. |

## Puntuació per RA

| RA | Nota | CA | Comentari |
|---|---:|---|---|
| RA3 | 8.8/10 | RA3.a, RA3.b, RA3.c, RA3.d | El codi mostra una implementació funcional de la lògica de servidor, una estructura de dades útil, una llibreria pròpia importada i dos resultats del domini documentats. La verificació visual no es pot confirmar directament perquè les captures citades no formen part dels fitxers inspeccionats. |

## Punts forts

- La regla és coherent amb el domini del centre de biomecànica i usa el servei i l'adjunt reals del formulari.
- src/regles.php està separat, s'importa amb require_once i les funcions obtenirInfoServei i calcularEstatReserva s'utilitzen realment.
- La resposta del servidor mostra estats diferents: pendent de revisió o confirmada automàticament.
- README.md i evidence/r2m3/verificacio.txt permeten repetir dos casos concrets.
- La traçabilitat inclou un commit específic per a la llibreria i un altre per a la integració i el tancament.

## Millores recomanades

- Les captures cas-pendent.png i cas-confirmat.png són citades en evidence/r2m3/verificacio.txt però estan presents però no inspeccionades en el payload; cal confirmar-les en revisió docent.
- La traça activa té dos commits candidats, no una seqüència completa d'inici, progrés i prova separada.
- La verificació aportada és manual i textual; no hi ha cap test executable inclòs.

## Com millorar les bones pràctiques de programació

- **Prioritat mitjana — src/reserva.php, bloc de processament POST i pujada de fitxers:** El mateix fitxer concentra lectura de POST, validació, processament de pujades, guardat de dades i preparació de la resposta. Extraure en una funció pròpia la validació/procés de l'adjunt o el processament de la reserva, mantenint en reserva.php només la coordinació del flux.
- **Prioritat baixa — README.md, secció "Decisions tècniques i traçabilitat":** La documentació explica la integració però no enllaça un fitxer específic docs/r2m3.md ni aporta una comprovació executable dels casos. Afegir, si es manté aquesta estructura, un registre r2m3 amb passos exactes o un test manual executable que confirme els dos estats.

## Bloquejos detectats

- Les evidències visuals citades en evidence/r2m3/verificacio.txt no han estat inspeccionades; cal revisió docent del resultat observable.

---

Resultat generat automàticament. La qualificació és provisional fins a la revisió docent.
