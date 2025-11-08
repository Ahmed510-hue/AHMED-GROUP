<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            // Men's Products
            [
                'name' => 'Classic Men\'s Trousers',
                'description' => 'Elegant formal trousers perfect for office wear',
                'price' => 45.99,
                'gender' => 'Men',
                'category' => 'Trousers',
                'stock' => 25,
                'is_available' => true,
            ],
            [
                'name' => 'Cotton Buttoned Shirt',
                'description' => 'Premium cotton shirt with button-down collar',
                'price' => 35.99,
                'gender' => 'Men',
                'category' => 'Buttoned Shirts',
                'stock' => 30,
                'is_available' => true,
            ],
            [
                'name' => 'Casual T-Shirt',
                'description' => 'Comfortable cotton t-shirt for everyday wear',
                'price' => 19.99,
                'gender' => 'Men',
                'category' => 'T-Shirts',
                'stock' => 50,
                'is_available' => true,
            ],
            [
                'name' => 'Gentle Dress Pants',
                'description' => 'Sophisticated dress pants for formal occasions',
                'price' => 55.99,
                'gender' => 'Men',
                'category' => 'Gentle Pants',
                'stock' => 15,
                'is_available' => true,
            ],
            [
                'name' => 'Casual Chinos',
                'description' => 'Versatile casual pants for everyday style',
                'price' => 39.99,
                'gender' => 'Men',
                'category' => 'Casual Pants',
                'stock' => 20,
                'is_available' => true,
            ],
            [
                'name' => 'Men\'s Casual Sneakers',
                'description' => 'Comfortable sneakers for daily wear',
                'price' => 65.99,
                'gender' => 'Men',
                'category' => 'Casual Shoes',
                'stock' => 18,
                'is_available' => true,
            ],
            [
                'name' => 'Leather Dress Shoes',
                'description' => 'Premium leather shoes for formal events',
                'price' => 89.99,
                'gender' => 'Men',
                'category' => 'Gentle Shoes',
                'stock' => 12,
                'is_available' => true,
            ],

            // Women's Products
            [
                'name' => 'Elegant Evening Dress',
                'description' => 'Beautiful dress perfect for special occasions',
                'price' => 79.99,
                'gender' => 'Women',
                'category' => 'Dresses',
                'stock' => 15,
                'is_available' => true,
            ],
            [
                'name' => 'Professional Office Suit',
                'description' => 'Tailored suit for the modern professional woman',
                'price' => 129.99,
                'gender' => 'Women',
                'category' => 'Office Clothes',
                'stock' => 10,
                'is_available' => true,
            ],
            [
                'name' => 'Silk Blouse',
                'description' => 'Luxurious silk blouse for elegant style',
                'price' => 49.99,
                'gender' => 'Women',
                'category' => 'Blouses',
                'stock' => 22,
                'is_available' => true,
            ],
            [
                'name' => 'A-Line Skirt',
                'description' => 'Classic A-line skirt for versatile styling',
                'price' => 39.99,
                'gender' => 'Women',
                'category' => 'Skirts',
                'stock' => 18,
                'is_available' => true,
            ],
            [
                'name' => 'Women\'s Heels',
                'description' => 'Elegant heels for formal occasions',
                'price' => 69.99,
                'gender' => 'Women',
                'category' => 'Women Shoes',
                'stock' => 14,
                'is_available' => true,
            ],
            [
                'name' => 'Designer Handbag',
                'description' => 'Stylish handbag to complete your look',
                'price' => 89.99,
                'gender' => 'Women',
                'category' => 'Accessories',
                'stock' => 8,
                'is_available' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
