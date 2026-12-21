<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $category
 * @property string $price
 * @property int $stock
 * @property int $min_stock
 * @property string|null $short_description
 * @property string|null $image_path
 * @property bool $is_featured
 * @property bool $is_active
 */
#[Fillable([
    'name',
    'slug',
    'category',
    'price',
    'stock',
    'min_stock',
    'short_description',
    'image_path',
    'is_featured',
    'is_active',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'min_stock' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
