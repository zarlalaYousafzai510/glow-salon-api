<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Haircut',
                'description' => 'Professional hair cutting and styling',
                'price' => 1500.00,
                'duration_minutes' => 45,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hair Coloring',
                'description' => 'Professional hair coloring service',
                'price' => 5000.00,
                'duration_minutes' => 120,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Facial',
                'description' => 'Deep cleansing facial treatment',
                'price' => 2500.00,
                'duration_minutes' => 60,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Manicure',
                'description' => 'Nail cleaning and polishing',
                'price' => 1200.00,
                'duration_minutes' => 40,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pedicure',
                'description' => 'Foot care and nail treatment',
                'price' => 1800.00,
                'duration_minutes' => 50,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($services as $service) {
            $exists = DB::table('services')
                ->where('name', $service['name'])
                ->exists();

            if (!$exists) {
                DB::table('services')->insert($service);
            }
        }
    }
}
