<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed familiar market sections so the first product form has real choices.
        foreach (['Books', 'Electronics', 'Home & Study'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
