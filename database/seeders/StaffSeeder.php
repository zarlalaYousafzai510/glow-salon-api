<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staffMembers = [
            [
                'name' => 'Ayesha Khan',
                'email' => 'ayesha@glowsalon.com',
                'phone' => '03001234567',
                'position' => 'Hair Stylist',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Fatima Ali',
                'email' => 'fatima@glowsalon.com',
                'phone' => '03001234568',
                'position' => 'Beauty Therapist',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sara Ahmed',
                'email' => 'sara@glowsalon.com',
                'phone' => '03001234569',
                'position' => 'Nail Technician',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($staffMembers as $staffMember) {
            $exists = DB::table('staff')
                ->where('email', $staffMember['email'])
                ->exists();

            if (!$exists) {
                DB::table('staff')->insert($staffMember);
            }
        }
    }
}
