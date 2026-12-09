# M0487 · Laravel: casos de prova, tests funcionalitat, tests unitaris i Faker

## Enunciat de la pràctica

Treballareu sobre una aplicació Laravel de catàleg d'estoc. El projecte ja inclou el codi funcional, una factory amb Faker i dades de demostració. No heu de desenvolupar l'aplicació: us centrareu en definir casos de prova i implementar proves unitàries i de funcionalitat.

L'aplicació permet consultar el catàleg, veure el detall d'un producte i registrar-ne una venda. Cada producte té nom, SKU, preu i estoc. En una venda correcta, l'estoc es redueix en la quantitat indicada.

### Objectius

- Convertir requisits en casos de prova amb resultats esperats.
- Diferenciar proves unitàries i de funcionalitat.
- Utilitzar PHPUnit i les eines de proves de Laravel.
- Generar dades per a les proves amb factories i Faker.

### Tasques

1. **Explora el codi.** Revisa les rutes, el controlador, el model, la migració i `ProductFactory`. Identifica què valida l'aplicació i quines regles aplica al descompte d'estoc.
2. **Descriu els casos de prova.** Abans de programar, completa una taula breu amb identificador, dades inicials, acció i resultat esperat. Inclou els casos següents:

| ID | Cas | Resultat esperat |
|---|---|---|
| F01 | Consultar el catàleg amb productes | Resposta correcta i noms dels productes visibles |
| F02 | Registrar una venda d'unitats disponibles | Redirecció correcta i estoc actualitzat a la base de dades |
| F03 | Intentar vendre més unitats de les disponibles | Operació rebutjada i estoc sense canvis |
| F04 | Enviar una quantitat zero o negativa | Error de validació i estoc sense canvis |
| U01 | Consultar si hi ha estoc per a la quantitat demanada | Cert quan la quantitat és positiva i no supera l'estoc; fals en cas contrari |
| U02 | Descomptar una quantitat disponible | L'estoc del model disminueix correctament |
| U03 | Descomptar una quantitat invàlida o superior a l'estoc | Es llança l'excepció corresponent i l'estoc no canvia |

3. **Implementa les proves de funcionalitat** a `tests/Feature/ProductControllerTest.php`. Fes peticions HTTP a les rutes i comprova les respostes, els errors i la persistència. Fes servir `RefreshDatabase` i factories; cada prova ha de ser independent.
4. **Implementa les proves unitàries** a `tests/Unit/ProductStockTest.php`. Prova els mètodes del model directament, sense peticions HTTP ni accés a la base de dades. Pots utilitzar un proveïdor de dades per cobrir diversos valors límit.
5. **Practica amb Faker.** Afegeix a `ProductFactory` els estats `outOfStock` (estoc zero) i `lowStock` (estoc d'1 a 5). Utilitza la factory per preparar les dades de les proves. Quan necessites un valor exacte, fixa'l explícitament en lloc de confiar en l'atzar.

Pots consultar [la guia de casos de prova](docs/casos-de-prova.md), [la guia de proves de funcionalitat](docs/proves-de-funcionalitat.md) i [la guia de proves unitàries](docs/tests-unitaris.md).

### Lliurament

Lliura la taula de casos de prova i els dos fitxers de proves completats. Executa `php artisan test` i inclou el resultat de l'execució. Anota qualsevol defecte detectat i com el reproduïxes.

### Temps de treball: 3 hores

| Temps | Activitat |
|---|---|
| 15 min | Preparar el projecte i executar-lo |
| 20 min | Revisar el codi i definir els casos |
| 40 min | Implementar les proves unitàries |
| 55 min | Implementar les proves de funcionalitat |
| 25 min | Completar i utilitzar la factory amb Faker |
| 25 min | Executar les proves, corregir errors i lliurar |

## Posada en marxa

Requisits: PHP 8.3 o superior, Composer i extensió PDO SQLite.

```bash
git clone https://github.com/daw2-inst-montsia/m0487-s2.1-tests.git
cd m0487-s2.1-tests
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Obri l'adreça que indique el servidor, normalment `http://127.0.0.1:8000`. La configuració de proves utilitza SQLite en memòria.

```bash
php artisan test
```

## Estructura principal

```text
app/Http/Controllers/ProductController.php
app/Models/Product.php
database/factories/ProductFactory.php
database/migrations/...create_products_table.php
database/seeders/DatabaseSeeder.php
docs/
tests/Feature/ProductControllerTest.php
tests/Unit/ProductStockTest.php
```
