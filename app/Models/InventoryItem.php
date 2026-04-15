<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'category',
        'description',
        'image',
        'quantity',
        'price',
        'status',
    ];

    protected $casts = [
        'price'    => 'decimal:2',
        'quantity' => 'integer',
    ];

    public static function categories(): array
    {
        return [
            'Electronics',
            'Clothing',
            'Food & Beverage',
            'Furniture',
            'Tools & Hardware',
            'Stationery',
            'Health & Beauty',
            'Sports & Outdoors',
            'Toys & Games',
            'Other',
        ];
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'in_stock'     => 'badge-success',
            'low_stock'    => 'badge-warning',
            'out_of_stock' => 'badge-danger',
            default        => 'badge-secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'in_stock'     => 'In Stock',
            'low_stock'    => 'Low Stock',
            'out_of_stock' => 'Out of Stock',
            default        => 'Unknown',
        };
    }
}
