# M0487 · Sprint 2.1 — Proves de funcionalitat en Laravel

## Enunciat

Treballareu sobre una aplicació Laravel de catàleg d'estoc. L'esquelet inclou l'aplicació, un CRUD de productes, una operació de venda, una factory amb Faker i arxius de proves preparats. La vostra feina és convertir els requisits en casos de prova i implementar proves unitàries i de funcionalitat. No cal desenvolupar l'aplicació des de zero.

Cada producte té nom, SKU únic, descripció opcional, preu i estoc. Es pot consultar el catàleg, veure'n el detall, crear, editar i eliminar productes, i registrar una venda que descompta unitats.

### Objectius

- Dissenyar casos de prova que es puguen comprovar.
- Distingir proves unitàries de proves de funcionalitat.
- Escriure proves amb PHPUnit i Laravel.
- Generar dades de prova amb factories i Faker.
- Executar les proves i interpretar-ne els resultats.

## Tasques

### 1. Explora el projecte

Llegeix les rutes, el controlador, el model, la migració, les vistes i `ProductFactory`. Anota les regles de validació i de negoci ja implementades. No canvies la funcionalitat per fer passar una prova; si detectes un defecte, documenta'l i proposa una correcció.

### 2. Dissenya els casos de prova

Abans de programar, crea una taula amb identificador, funcionalitat, tipus, dades inicials, acció i resultat esperat. Inclou com a mínim:

| ID | Cas | Tipus recomanat | Resultat esperat |
|---|---|---|---|
| F01 | Catàleg amb productes | Funcionalitat | Resposta correcta i productes visibles |
| F02 | Catàleg buit | Funcionalitat | Estat buit visible |
| F03 | Detall d'un producte existent | Funcionalitat | Es mostren les dades |
| F04 | Detall d'un producte inexistent | Funcionalitat | 404 |
| F05 | Crear producte vàlid | Funcionalitat | Es desa i es redirigeix al detall |
| F06 | Crear sense camps obligatoris | Funcionalitat | Errors de validació; no es desa |
| F07 | SKU duplicat | Funcionalitat | Error al camp SKU |
| F08 | Preu zero o negatiu | Funcionalitat | Error de validació |
| F09 | Estoc negatiu | Funcionalitat | Error de validació |
| F10 | Editar producte vàlid | Funcionalitat | Canvis desats |
| F11 | Eliminar producte | Funcionalitat | Registre eliminat |
| F12 | Venda d'unitats disponibles | Funcionalitat | Estoc descomptat |
| F13 | Venda superior a l'estoc | Funcionalitat | Operació rebutjada i estoc intacte |
| F14 | Venda de zero o quantitat negativa | Funcionalitat | Error de validació i estoc intacte |
| U01 | Estoc suficient per a una quantitat positiva | Unitària | Retorna cert |
| U02 | Quantitat superior a l'estoc | Unitària | Retorna fals |
| U03 | Descomptar quantitat disponible | Unitària | Estoc actualitzat |
| U04 | Descomptar més unitats de les disponibles | Unitària | Excepció; estoc intacte |
| U05 | Descomptar zero o valor negatiu | Unitària | Excepció; estoc intacte |

Els casos són un punt de partida: podeu afegir-ne si els justifiqueu amb el comportament del codi.

### 3. Proves de funcionalitat

Completa `tests/Feature/ProductControllerTest.php`. Fes peticions HTTP a les rutes i comprova respostes, redireccions, contingut, errors de validació, persistència i canvis d'estoc. Fes servir `RefreshDatabase`; cada prova ha de ser independent de les altres.

### 4. Proves unitàries

Completa `tests/Unit/ProductStockTest.php`. Prova directament els mètodes d'estoc del model, sense peticions HTTP ni base de dades. Comprova resultats, límits i excepcions, incloent-hi que una operació rebutjada no modifica l'estoc.

### 5. Faker i factories

La factory `database/factories/ProductFactory.php` ja genera valors amb Faker. Revisa que siguen compatibles amb migració i validació. Afegeix els estats `outOfStock` (estoc 0) i `lowStock` (estoc d'1 a 5). Completa `DatabaseSeeder` perquè cree almenys 30 productes i mantinga SKU únics. Usa factories a les proves quan no necessites valors literals; quan el cas depenga d'un valor exacte, fixa'l explícitament amb `state()` o `create([...])`. No pressuposes que Faker generarà sempre el mateix valor.

### 6. Execució i documentació

Executa `php artisan test` i documenta la taula final, la diferència entre els dos tipus de prova, l'estratègia per a les dades, els resultats i els defectes trobats amb la manera de reproduir-los.

## Posada en marxa

Requisits: PHP 8.3+, Composer i PDO SQLite.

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

Obri l'adreça que indique el servidor, normalment `http://127.0.0.1:8000`. Per a les proves s'utilitza SQLite en memòria i no cal una base externa:

```bash
php artisan test
php artisan test tests/Unit
php artisan test tests/Feature
```

## Estructura principal

```text
app/Http/Controllers/ProductController.php
app/Models/Product.php
database/factories/ProductFactory.php
database/migrations/...create_products_table.php
database/seeders/DatabaseSeeder.php
resources/views/products/
routes/web.php
tests/Feature/ProductControllerTest.php
tests/Unit/ProductStockTest.php
```

## Referències

- [Laravel 13: Testing](https://laravel.com/docs/13.x/testing)
- [Laravel 13: Database Testing](https://laravel.com/docs/13.x/database-testing)
- [Laravel 13: Eloquent Factories](https://laravel.com/docs/13.x/eloquent-factories)
