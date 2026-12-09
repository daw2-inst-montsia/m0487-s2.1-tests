# Què és una prova de funcionalitat?

Una **prova de funcionalitat** comprova el comportament d'una funcionalitat des de la perspectiva de qui utilitza l'aplicació. En Laravel, una prova pot fer una petició HTTP a una ruta i comprovar la resposta i els efectes que ha produït, com ara un canvi a la base de dades.

Per exemple, per provar una venda, enviem una petició a la ruta de venda i comprovem que l'aplicació redirigeix correctament i que l'estoc s'ha actualitzat. La prova passa per diverses parts de l'aplicació (ruta, controlador, model i base de dades); per això també es coneix com a prova d'integració o *feature test* en Laravel.

## Exemple: venda de dues unitats

Si el producte té 5 unitats, vendre'n 2 ha de deixar-ne 3. Una prova Laravel podria ser:

```php
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_sale_reduces_the_product_stock(): void
    {
        $product = Product::factory()->create(['stock' => 5]);

        $response = $this->post(
            route('products.sell', $product),
            ['quantity' => 2],
        );

        $response->assertRedirect(route('products.show', $product));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 3,
        ]);
    }
}
```

La factory crea un producte de prova a la base de dades. La petició recorre l'aplicació i les assertions comproven el resultat que interessa: la redirecció i el nou estoc.

## Què podeu comprovar

- El codi de resposta o la redirecció.
- El contingut que veu l'usuari.
- Els errors de validació.
- Que una operació crea, actualitza o no modifica dades.
- Que una ruta inexistent o un recurs absent dona el resultat esperat.

## Webgrafia

- [Laravel 13: HTTP Tests](https://laravel.com/docs/13.x/http-tests)
- [Laravel 13: Database Testing](https://laravel.com/docs/13.x/database-testing)
- [Laravel 13: Testing](https://laravel.com/docs/13.x/testing)
