<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LeaveType::insert([
            [
                'name' => 'annual',
                'default_quota' => 12,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'sick',
                'default_quota' => 6,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
