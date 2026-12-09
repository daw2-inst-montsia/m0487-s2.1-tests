# Què és un test unitari?

Un **test unitari** comprova una unitat petita del programa de manera aïllada, normalment un mètode o una classe. La prova li proporciona unes dades, executa el mètode i compara el resultat amb el que s'esperava.

En aquesta pràctica, els tests unitaris comproven les regles d'estoc del model `Product`. No fan peticions HTTP ni necessiten consultar la base de dades. Així podem comprovar ràpidament la lògica del model sense implicar el controlador ni les vistes.

## Exemple: descomptar estoc

El mètode `removeStock` rep una quantitat i modifica l'estoc del producte. Si el producte té 5 unitats i en descomptem 2, n'han de quedar 3:

```php
use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ProductStockTest extends TestCase
{
    public function test_remove_stock_decreases_the_quantity(): void
    {
        $product = new Product(['stock' => 5]);

        $product->removeStock(2);

        $this->assertSame(3, $product->stock);
    }
}
```

El producte es crea en memòria; no es desa amb `save()` i no s'utilitza una base de dades. El test se centra en el resultat del mètode.

També cal provar situacions que no són vàlides. Per exemple, si es demana descomptar més unitats de les disponibles, el mètode ha de llançar una excepció. Un cas addicional comprovaria que una quantitat zero o negativa també es rebutja. En aquests casos, definiu les dades i el resultat esperat abans d'escriure el test.

## Què convé comprovar

- Resultats vàlids i valors límit.
- Que es llança l'excepció esperada quan l'entrada és invàlida.
- Que una operació rebutjada no deixa el model en un estat incorrecte.
- Que la prova comprova el comportament del mètode, sense afegir-hi peticions HTTP o base de dades si no calen.

## Diferència respecte d'una prova de funcionalitat

El test unitari anterior comprova directament la lògica de `removeStock`. La prova de funcionalitat de la guia corresponent envia una petició HTTP, que passa per la ruta i el controlador, i comprova també el resultat a la base de dades.

## Webgrafia

- [PHPUnit 12.5: Writing Tests](https://docs.phpunit.de/en/12.5/writing-tests-for-phpunit.html)
- [PHPUnit 12.5: Assertions](https://docs.phpunit.de/en/12.5/assertions.html)
- [Laravel 13: Testing](https://laravel.com/docs/13.x/testing)
