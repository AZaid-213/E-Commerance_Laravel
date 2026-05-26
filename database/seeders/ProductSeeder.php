<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeder.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            [
                'name' => 'Classic Cotton T-Shirt',
                'description' => 'Comfortable cotton t-shirt perfect for everyday wear. Made from 100% organic cotton.',
                'price' => 29.99,
                'brand' => 'ComfortWear',
                'quantity' => 50,
                'image' => 'https://via.placeholder.com/400x400/667eea/ffffff?text=T-Shirt',
                'colors' => ['Red', 'Blue', 'Black', 'White'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'category' => 'clothing'
            ],
            [
                'name' => 'Denim Jacket',
                'description' => 'Stylish denim jacket with a modern fit. Perfect for layering.',
                'price' => 79.99,
                'brand' => 'DenimCo',
                'quantity' => 30,
                'image' => 'https://via.placeholder.com/400x400/4ecdc4/ffffff?text=Denim+Jacket',
                'colors' => ['Blue', 'Black', 'White'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'category' => 'clothing'
            ],
            [
                'name' => 'Summer Dress',
                'description' => 'Light and airy summer dress perfect for warm weather.',
                'price' => 59.99,
                'brand' => 'SummerStyle',
                'quantity' => 25,
                'image' => 'https://via.placeholder.com/400x400/ff6b6b/ffffff?text=Summer+Dress',
                'colors' => ['Pink', 'Yellow', 'White', 'Blue'],
                'sizes' => ['XS', 'S', 'M', 'L'],
                'category' => 'clothing'
            ],
            [
                'name' => 'Casual Sneakers',
                'description' => 'Comfortable sneakers for everyday activities.',
                'price' => 89.99,
                'brand' => 'StepForward',
                'quantity' => 40,
                'image' => 'https://via.placeholder.com/400x400/a8edea/333333?text=Sneakers',
                'colors' => ['White', 'Black', 'Red'],
                'sizes' => ['7', '8', '9', '10', '11'],
                'category' => 'shoes'
            ],
            [
                'name' => 'Formal Shirt',
                'description' => 'Professional formal shirt for business occasions.',
                'price' => 49.99,
                'brand' => 'BusinessWear',
                'quantity' => 35,
                'image' => 'https://via.placeholder.com/400x400/ffecd2/333333?text=Formal+Shirt',
                'colors' => ['White', 'Blue', 'Black'],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'category' => 'clothing'
            ],
            [
                'name' => 'Leather Handbag',
                'description' => 'Elegant leather handbag with multiple compartments.',
                'price' => 129.99,
                'brand' => 'LuxuryBags',
                'quantity' => 20,
                'image' => 'https://via.placeholder.com/400x400/a8caba/ffffff?text=Handbag',
                'colors' => ['Brown', 'Black', 'Red'],
                'sizes' => ['One Size'],
                'category' => 'accessories'
            ],
            [
                'name' => 'Sports Hoodie',
                'description' => 'Warm and comfortable hoodie for sports and casual wear.',
                'price' => 69.99,
                'brand' => 'SportyWear',
                'quantity' => 45,
                'image' => 'https://via.placeholder.com/400x400/667eea/ffffff?text=Hoodie',
                'colors' => ['Black', 'Gray', 'Red', 'Blue'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'category' => 'clothing'
            ],
            [
                'name' => 'Skinny Jeans',
                'description' => 'Trendy skinny jeans with stretch fabric for comfort.',
                'price' => 79.99,
                'brand' => 'TrendyDenim',
                'quantity' => 60,
                'image' => 'https://via.placeholder.com/400x400/f093fb/ffffff?text=Jeans',
                'colors' => ['Blue', 'Black', 'Gray'],
                'sizes' => ['28', '30', '32', '34', '36'],
                'category' => 'clothing'
            ],
            [
                'name' => 'Running Shoes',
                'description' => 'High-performance running shoes with advanced cushioning.',
                'price' => 119.99,
                'brand' => 'RunFast',
                'quantity' => 30,
                'image' => 'https://via.placeholder.com/400x400/4facfe/ffffff?text=Running+Shoes',
                'colors' => ['Black', 'White', 'Blue', 'Red'],
                'sizes' => ['7', '8', '9', '10', '11', '12'],
                'category' => 'shoes'
            ],
            [
                'name' => 'Wool Sweater',
                'description' => 'Cozy wool sweater perfect for cold weather.',
                'price' => 89.99,
                'brand' => 'WarmWear',
                'quantity' => 25,
                'image' => 'https://via.placeholder.com/400x400/43e97b/ffffff?text=Sweater',
                'colors' => ['Gray', 'Black', 'Blue', 'Red'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'category' => 'clothing'
            ],
            [
                'name' => 'Baseball Cap',
                'description' => 'Classic baseball cap with adjustable strap.',
                'price' => 24.99,
                'brand' => 'CapStyle',
                'quantity' => 80,
                'image' => 'https://via.placeholder.com/400x400/fa709a/ffffff?text=Cap',
                'colors' => ['Black', 'White', 'Red', 'Blue'],
                'sizes' => ['One Size'],
                'category' => 'accessories'
            ],
            [
                'name' => 'Polo Shirt',
                'description' => 'Classic polo shirt suitable for casual and semi-formal occasions.',
                'price' => 39.99,
                'brand' => 'PoloClassic',
                'quantity' => 55,
                'image' => 'https://via.placeholder.com/400x400/a8edea/333333?text=Polo+Shirt',
                'colors' => ['White', 'Black', 'Blue', 'Green'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'category' => 'clothing'
            ],
            [
                'name' => 'Ankle Boots',
                'description' => 'Stylish ankle boots perfect for autumn and winter.',
                'price' => 99.99,
                'brand' => 'BootCraft',
                'quantity' => 35,
                'image' => 'https://via.placeholder.com/400x400/d299c2/ffffff?text=Boots',
                'colors' => ['Brown', 'Black'],
                'sizes' => ['6', '7', '8', '9', '10'],
                'category' => 'shoes'
            ],
            [
                'name' => 'Silk Scarf',
                'description' => 'Luxurious silk scarf with elegant patterns.',
                'price' => 49.99,
                'brand' => 'SilkLux',
                'quantity' => 40,
                'image' => 'https://via.placeholder.com/400x400/89f7fe/333333?text=Scarf',
                'colors' => ['Red', 'Blue', 'Green', 'Purple'],
                'sizes' => ['One Size'],
                'category' => 'accessories'
            ],
            [
                'name' => 'Cargo Pants',
                'description' => 'Durable cargo pants with multiple pockets.',
                'price' => 69.99,
                'brand' => 'UtilityWear',
                'quantity' => 45,
                'image' => 'https://via.placeholder.com/400x400/fdbb2d/333333?text=Cargo+Pants',
                'colors' => ['Khaki', 'Black', 'Green'],
                'sizes' => ['30', '32', '34', '36', '38'],
                'category' => 'clothing'
            ],
            [
                'name' => 'Leather Wallet',
                'description' => 'Premium leather wallet with RFID protection.',
                'price' => 39.99,
                'brand' => 'WalletCraft',
                'quantity' => 70,
                'image' => 'https://via.placeholder.com/400x400/667eea/ffffff?text=Wallet',
                'colors' => ['Brown', 'Black'],
                'sizes' => ['One Size'],
                'category' => 'accessories'
            ],
            [
                'name' => 'Windbreaker Jacket',
                'description' => 'Lightweight windbreaker perfect for outdoor activities.',
                'price' => 59.99,
                'brand' => 'OutdoorGear',
                'quantity' => 30,
                'image' => 'https://via.placeholder.com/400x400/f093fb/ffffff?text=Windbreaker',
                'colors' => ['Blue', 'Black', 'Green', 'Red'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'category' => 'clothing'
            ],
            [
                'name' => 'Designer Sunglasses',
                'description' => 'Stylish sunglasses with UV protection.',
                'price' => 79.99,
                'brand' => 'SunStyle',
                'quantity' => 50,
                'image' => 'https://via.placeholder.com/400x400/4facfe/ffffff?text=Sunglasses',
                'colors' => ['Black', 'Brown', 'Blue'],
                'sizes' => ['One Size'],
                'category' => 'accessories'
            ]
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}