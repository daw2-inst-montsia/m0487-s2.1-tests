<!doctype html>
<html lang="ca"><head><meta charset="utf-8"><title>Edita {{ $product->name }}</title></head>
<body><h1>Edita {{ $product->name }}</h1>@include('products.form', ['action' => route('products.update', $product), 'method' => 'PUT'])</body></html>
