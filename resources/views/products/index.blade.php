<!doctype html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catàleg de productes</title>
</head>
<body>
    <h1>Catàleg de productes</h1>
    @if (session('status')) <p role="status">{{ session('status') }}</p> @endif
    @forelse ($products as $product)
        <article>
            <h2><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h2>
            <p>SKU: {{ $product->sku }} · Preu: {{ $product->price }} € · Estoc: {{ $product->stock }}</p>
        </article>
    @empty
        <p>No hi ha productes al catàleg.</p>
    @endforelse
</body>
</html>
