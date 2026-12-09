<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    @foreach (['name' => 'Nom', 'sku' => 'SKU', 'description' => 'Descripció', 'price' => 'Preu', 'stock' => 'Estoc'] as $field => $label)
        <div>
            <label for="{{ $field }}">{{ $label }}</label>
            @if ($field === 'description')
                <textarea id="{{ $field }}" name="{{ $field }}">{{ old($field, $product->$field) }}</textarea>
            @else
                <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $product->$field) }}"
                    @if (in_array($field, ['price', 'stock'])) type="number" step="{{ $field === 'price' ? '0.01' : '1' }}" @endif>
            @endif
            @error($field) <p>{{ $message }}</p> @enderror
        </div>
    @endforeach
    <button type="submit">Desa</button>
</form>
