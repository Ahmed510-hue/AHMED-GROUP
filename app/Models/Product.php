<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'gender',
        'category',
        'stock',
        'image',
        'sizes',
        'colors',
        'additional_images',
        'is_available',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'is_available' => 'boolean',
        'sizes' => 'array',
        'colors' => 'array',
        'additional_images' => 'array',
    ];

    /**
     * Check if product is in stock.
     *
     * @return bool
     */
    public function inStock()
    {
        return $this->stock > 0 && $this->is_available;
    }

    /**
     * Get men's categories.
     *
     * @return array
     */
    public static function getMenCategories()
    {
        return [
            'Trousers',
            'Buttoned Shirts',
            'T-Shirts',
            'Gentle Pants',
            'Casual Pants',
            'Casual Shoes',
            'Gentle Shoes',
        ];
    }

    /**
     * Get women's categories.
     *
     * @return array
     */
    public static function getWomenCategories()
    {
        return [
            'Dresses',
            'Office Clothes',
            'Blouses',
            'Skirts',
            'Women Shoes',
            'Accessories',
        ];
    }
}
