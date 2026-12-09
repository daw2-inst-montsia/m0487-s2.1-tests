<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', ['products' => Product::query()->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('products.create', ['product' => new Product()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = Product::create($this->validatedData($request));

        return to_route('products.show', $product)->with('status', 'Producte creat correctament.');
    }

    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validatedData($request));

        return to_route('products.show', $product)->with('status', 'Producte actualitzat correctament.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return to_route('products.index')->with('status', 'Producte eliminat correctament.');
    }

    public function sell(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);

        try {
            $product->removeStock((int) $data['quantity']);
        } catch (RuntimeException $exception) {
            return back()->withErrors(['quantity' => $exception->getMessage()]);
        }

        $product->save();

        return to_route('products.show', $product)->with('status', 'Venda registrada correctament.');
    }

    private function validatedData(Request $request): array
    {
        $ignoreId = $request->route('product')?->id ?? 'NULL';

        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'sku' => ['required', 'string', 'max:40', 'unique:products,sku,'.$ignoreId],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);
    }
}
