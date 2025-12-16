<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Car;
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
        // Create test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create test cars
        Car::create([
            'brand' => 'Toyota',
            'model' => 'Camry',
            'type' => 'Sedan',
            'price_per_day' => 50.00,
            'status' => 'available',
        ]);

        Car::create([
            'brand' => 'Honda',
            'model' => 'Civic',
            'type' => 'Sedan',
            'price_per_day' => 45.00,
            'status' => 'available',
        ]);

        Car::create([
            'brand' => 'Ford',
            'model' => 'Mustang',
            'type' => 'Sports',
            'price_per_day' => 85.00,
            'status' => 'available',
        ]);
    }
}
