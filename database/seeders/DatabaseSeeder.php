<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create categories first because each sample product points to one of them.
        $this->call([
            CategorySeeder::class,
            SellerSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
