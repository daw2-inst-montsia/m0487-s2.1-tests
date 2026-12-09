<!doctype html>
<html lang="ca">
<head><meta charset="utf-8"><title>{{ $product->name }}</title></head>
<body>
    <p><a href="{{ route('products.index') }}">Torna al catàleg</a></p>
    @if (session('status')) <p role="status">{{ session('status') }}</p> @endif
    <h1>{{ $product->name }}</h1>
    <p>SKU: {{ $product->sku }}</p>
    <p>Descripció: {{ $product->description ?: 'Sense descripció' }}</p>
    <p>Preu: {{ $product->price }} €</p><p>Estoc: {{ $product->stock }}</p>
    <p><a href="{{ route('products.edit', $product) }}">Edita</a></p>
    <form method="POST" action="{{ route('products.sell', $product) }}">
        @csrf
        <label for="quantity">Unitats a vendre</label>
        <input id="quantity" name="quantity" type="number" min="1" value="1">
        @error('quantity') <p>{{ $message }}</p> @enderror
        <button type="submit">Registra la venda</button>
    </form>
    <form method="POST" action="{{ route('products.destroy', $product) }}">
        @csrf @method('DELETE') <button type="submit">Elimina</button>
    </form>
</body>
</html>
