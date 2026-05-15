<?php

namespace Database\Seeders;

use App\Models\User;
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
        // User::factory(10)->create();

        $user = User::factory()->create([
            'name' => 'Admin iReen',
            'email' => 'admin@mail.com',
            'password' => bcrypt('password123'),
        ]);

        $product = \App\Models\Product::create([
            'name' => 'Laptop ASUS ROG',
            'price' => 25000000,
        ]);

        $product->variants()->createMany([
            [
                'name' => 'ROG Zephyrus G14',
                'description' => 'High performance gaming laptop',
                'processor' => 'Ryzen 9',
                'memory' => '32GB',
                'storage' => '1TB SSD',
            ],
            [
                'name' => 'ROG Strix G16',
                'description' => 'Budget friendly gaming laptop',
                'processor' => 'Core i7',
                'memory' => '16GB',
                'storage' => '512GB SSD',
            ],
        ]);
    }
}
