<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Car;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = [
            [
                'brand' => 'Toyota',
                'model' => 'Camry',
                'type' => 'sedan',
                'fuel_type' => 'gasoline',
                'seats' => 5,
                'transmission' => 'automatic',
                'location' => 'Downtown Station',
                'price_per_day' => 50.00,
                'status' => 'available',
                'maintenance' => false,
            ],
            [
                'brand' => 'Honda',
                'model' => 'CR-V',
                'type' => 'suv',
                'fuel_type' => 'gasoline',
                'seats' => 5,
                'transmission' => 'automatic',
                'location' => 'Airport Branch',
                'price_per_day' => 65.00,
                'status' => 'available',
                'maintenance' => false,
            ],
            [
                'brand' => 'Mazda',
                'model' => 'CX-5',
                'type' => 'suv',
                'fuel_type' => 'diesel',
                'seats' => 5,
                'transmission' => 'automatic',
                'location' => 'Downtown Station',
                'price_per_day' => 70.00,
                'status' => 'available',
                'maintenance' => false,
            ],
            [
                'brand' => 'Ford',
                'model' => 'Fusion',
                'type' => 'sedan',
                'fuel_type' => 'gasoline',
                'seats' => 5,
                'transmission' => 'manual',
                'location' => 'Downtown Station',
                'price_per_day' => 45.00,
                'status' => 'available',
                'maintenance' => false,
            ],
            [
                'brand' => 'BMW',
                'model' => '3 Series',
                'type' => 'sedan',
                'fuel_type' => 'diesel',
                'seats' => 5,
                'transmission' => 'automatic',
                'location' => 'Airport Branch',
                'price_per_day' => 120.00,
                'status' => 'available',
                'maintenance' => false,
            ],
            [
                'brand' => 'Hyundai',
                'model' => 'Santa Fe',
                'type' => 'suv',
                'fuel_type' => 'gasoline',
                'seats' => 7,
                'transmission' => 'automatic',
                'location' => 'Downtown Station',
                'price_per_day' => 75.00,
                'status' => 'available',
                'maintenance' => false,
            ],
            [
                'brand' => 'Kia',
                'model' => 'Sorento',
                'type' => 'suv',
                'fuel_type' => 'diesel',
                'seats' => 7,
                'transmission' => 'automatic',
                'location' => 'Airport Branch',
                'price_per_day' => 80.00,
                'status' => 'available',
                'maintenance' => false,
            ],
            [
                'brand' => 'Nissan',
                'model' => 'Altima',
                'type' => 'sedan',
                'fuel_type' => 'gasoline',
                'seats' => 5,
                'transmission' => 'automatic',
                'location' => 'Downtown Station',
                'price_per_day' => 48.00,
                'status' => 'available',
                'maintenance' => false,
            ],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
