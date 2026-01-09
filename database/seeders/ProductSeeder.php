<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Premium Cotton T-Shirt',
                'description' => 'High-quality cotton t-shirt with comfortable fit and durable fabric.',
                'price' => 85000,
                'category' => 'kaos',
                'brand' => 'Uniqlo',
                'image' => '/images/products/tshirt1.jpg',
                'is_best_seller' => true,
                'is_new_stock' => false,
                'stock_quantity' => 50,
                'size' => 'M',
                'color' => 'White',
            ],
            [
                'name' => 'Formal Slim-Fit Shirt',
                'description' => 'Elegant formal shirt perfect for office wear and special occasions.',
                'price' => 120000,
                'category' => 'kemeja',
                'brand' => 'H&M',
                'image' => '/images/products/shirt1.jpg',
                'is_best_seller' => true,
                'is_new_stock' => false,
                'stock_quantity' => 30,
                'size' => 'L',
                'color' => 'Blue',
            ],
            [
                'name' => 'Bomber Jacket Premium',
                'description' => 'Stylish bomber jacket with premium materials and modern design.',
                'price' => 250000,
                'category' => 'jaket',
                'brand' => 'Zara',
                'image' => '/images/products/jacket1.jpg',
                'is_best_seller' => false,
                'is_new_stock' => true,
                'stock_quantity' => 20,
                'size' => 'M',
                'color' => 'Black',
            ],
            [
                'name' => 'Designer Jeans',
                'description' => 'High-quality designer jeans with perfect fit and comfort.',
                'price' => 180000,
                'category' => 'celana',
                'brand' => 'Levi\'s',
                'image' => '/images/products/jeans1.jpg',
                'is_best_seller' => true,
                'is_new_stock' => false,
                'stock_quantity' => 40,
                'size' => '32',
                'color' => 'Dark Blue',
            ],
            [
                'name' => 'Running Shoes',
                'description' => 'Comfortable running shoes with advanced cushioning technology.',
                'price' => 350000,
                'category' => 'sepatu',
                'brand' => 'Nike',
                'image' => '/images/products/shoes1.jpg',
                'is_best_seller' => false,
                'is_new_stock' => true,
                'stock_quantity' => 25,
                'size' => '42',
                'color' => 'White',
            ],
            [
                'name' => 'Thermal Long-Sleeve Shirt',
                'description' => 'Moisture-wicking thermal shirt perfect for sports and outdoor activities.',
                'price' => 120000,
                'category' => 'kaos',
                'brand' => 'Adidas',
                'image' => '/images/products/thermal1.jpg',
                'is_best_seller' => false,
                'is_new_stock' => true,
                'stock_quantity' => 35,
                'size' => 'L',
                'color' => 'Gray',
            ],
            [
                'name' => 'Casual Polo Shirt',
                'description' => 'Classic polo shirt with breathable fabric for everyday wear.',
                'price' => 95000,
                'category' => 'kaos',
                'brand' => 'Ralph Lauren',
                'image' => '/images/products/polo1.jpg',
                'is_best_seller' => true,
                'is_new_stock' => false,
                'stock_quantity' => 45,
                'size' => 'M',
                'color' => 'Navy',
            ],
            [
                'name' => 'Leather Jacket',
                'description' => 'Genuine leather jacket with timeless design and premium quality.',
                'price' => 450000,
                'category' => 'jaket',
                'brand' => 'Gucci',
                'image' => '/images/products/leather1.jpg',
                'is_best_seller' => false,
                'is_new_stock' => true,
                'stock_quantity' => 15,
                'size' => 'L',
                'color' => 'Brown',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
