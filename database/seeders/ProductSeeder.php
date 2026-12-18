<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Each sample listing uses a category row seeded before this seeder runs.
        $sampleProducts = [
            [
                'category' => 'Books',
                'name' => 'PHP Essentials Field Guide',
                'slug' => 'php-essentials-field-guide',
                'description' => 'A compact reference for learning PHP syntax and everyday programming concepts.',
                'price' => '24.90',
                'stock' => 18,
                'is_available' => true,
            ],
            [
                'category' => 'Electronics',
                'name' => 'Wireless Study Mouse',
                'slug' => 'wireless-study-mouse',
                'description' => 'A simple wireless mouse for a home study desk.',
                'price' => '19.95',
                'stock' => 12,
                'is_available' => true,
            ],
            [
                'category' => 'Home & Study',
                'name' => 'Adjustable Desk Lamp',
                'slug' => 'adjustable-desk-lamp',
                'description' => 'An adjustable lamp to brighten a reading or work space.',
                'price' => '32.50',
                'stock' => 7,
                'is_available' => true,
            ],
        ];

        foreach ($sampleProducts as $sampleProduct) {
            $category = Category::query()
                ->where('name', $sampleProduct['category'])
                ->firstOrFail();

            // Looking up by slug makes this seeder safe to run more than once.
            Product::firstOrCreate(
                ['slug' => $sampleProduct['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $sampleProduct['name'],
                    'description' => $sampleProduct['description'],
                    'price' => $sampleProduct['price'],
                    'stock' => $sampleProduct['stock'],
                    'is_available' => $sampleProduct['is_available'],
                ],
            );
        }
    }
}
