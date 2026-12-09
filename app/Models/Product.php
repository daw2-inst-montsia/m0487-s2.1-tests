<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use RuntimeException;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'sku', 'description', 'price', 'stock'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    public function hasStockFor(int $quantity): bool
    {
        return $quantity > 0 && $this->stock >= $quantity;
    }

    public function removeStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('La quantitat ha de ser superior a zero.');
        }

        if ($quantity > $this->stock) {
            throw new RuntimeException('No hi ha prou unitats disponibles.');
        }

        $this->stock -= $quantity;
    }
}
