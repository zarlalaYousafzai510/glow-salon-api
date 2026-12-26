<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $services = [
            [
                'name' => 'Haircut',
                'description' => 'Professional hair cutting and styling',
                'price' => 1500.00,
                'duration_minutes' => 45,
                'is_active' => true,
            ],
            [
                'name' => 'Hair Coloring',
                'description' => 'Professional hair coloring service',
                'price' => 5000.00,
                'duration_minutes' => 120,
                'is_active' => true,
            ],
            [
                'name' => 'Facial',
                'description' => 'Deep cleansing facial treatment',
                'price' => 2500.00,
                'duration_minutes' => 60,
                'is_active' => true,
            ],
            [
                'name' => 'Manicure',
                'description' => 'Nail cleaning and polishing',
                'price' => 1200.00,
                'duration_minutes' => 40,
                'is_active' => true,
            ],
            [
                'name' => 'Pedicure',
                'description' => 'Foot care and nail treatment',
                'price' => 1800.00,
                'duration_minutes' => 50,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            if (!DB::table('services')->where('name', $service['name'])->exists()) {
                DB::table('services')->insert($service + [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $staffMembers = [
            [
                'name' => 'Ayesha Khan',
                'email' => 'ayesha@glowsalon.com',
                'phone' => '03001234567',
                'position' => 'Hair Stylist',
                'is_active' => true,
            ],
            [
                'name' => 'Fatima Ali',
                'email' => 'fatima@glowsalon.com',
                'phone' => '03001234568',
                'position' => 'Beauty Therapist',
                'is_active' => true,
            ],
            [
                'name' => 'Sara Ahmed',
                'email' => 'sara@glowsalon.com',
                'phone' => '03001234569',
                'position' => 'Nail Technician',
                'is_active' => true,
            ],
        ];

        foreach ($staffMembers as $staffMember) {
            if (!DB::table('staff')->where('email', $staffMember['email'])->exists()) {
                DB::table('staff')->insert($staffMember + [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('staff')
            ->whereIn('email', [
                'ayesha@glowsalon.com',
                'fatima@glowsalon.com',
                'sara@glowsalon.com',
            ])
            ->delete();

        DB::table('services')
            ->whereIn('name', [
                'Haircut',
                'Hair Coloring',
                'Facial',
                'Manicure',
                'Pedicure',
            ])
            ->delete();
    }
};
