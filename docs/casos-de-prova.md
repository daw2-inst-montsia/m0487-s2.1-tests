# Què és un cas de prova?

Un **cas de prova** descriu una situació concreta que volem comprovar. Abans d'escriure codi, especifica les condicions inicials, les dades d'entrada, l'acció i el resultat que esperem observar. Això permet saber què significa que una funcionalitat funciona correctament.

Un cas de prova no és encara el test automatitzat: és la descripció del comportament que després comprovarem manualment o amb codi.

## Exemple: vendre productes

Suposem que el producte «Teclat» té 8 unitats disponibles.

| Element | Descripció |
|---|---|
| Identificador | F02 |
| Condicions inicials | Existeix el producte Teclat amb estoc 8 |
| Dades d'entrada | Quantitat a vendre: 3 |
| Acció | Enviar el formulari de venda del producte |
| Resultat esperat | L'aplicació accepta l'operació i l'estoc queda en 5 |

Aquest cas descriu una venda vàlida. Un altre cas diferent hauria de provar una venda superior a les 8 unitats i especificar que l'operació es rebutja i que l'estoc continua sent 8.

## Com redactar bons casos

- Escriu una situació concreta i reproduïble.
- Indica valors exactes quan siguen importants per al resultat.
- Defineix un resultat observable, no expressions vagues com «funciona bé».
- Inclou casos vàlids, invàlids i límits rellevants.
- Comprova una idea principal per cas; separa situacions amb resultats esperats diferents.

## Webgrafia

- [ISTQB Glossary: test case](https://glossary.istqb.org/en_US/term/test-case?exact_matches_first=true)
- [Laravel 13: Testing](https://laravel.com/docs/13.x/testing)
