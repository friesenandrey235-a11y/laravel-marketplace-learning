<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    /**
     * Create a local-only demo account so a new student can try the sign-in flow.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'seller@example.test'],
            [
                'name' => 'Demo Seller',
                'password' => 'password',
            ],
        );
    }
}
