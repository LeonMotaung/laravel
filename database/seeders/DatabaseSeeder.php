<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Department;
use App\Models\Subdivision;
use App\Models\SlaRule;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a Super Admin
        $superAdmin = User::create([
            'name' => 'System Super Admin',
            'email' => 'admin@mafube.gov.za',
            'password' => Hash::make('password123'), // Force change in prod
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        // 2. Create Infrastructure Department
        $infra = Department::create([
            'name' => 'Infrastructure & Technical Services',
            'code' => 'ITS'
        ]);

        // 3. Create Subdivisions
        $water = Subdivision::create([
            'department_id' => $infra->id,
            'name' => 'Water & Sanitation',
            'code' => 'WTR'
        ]);

        $electricity = Subdivision::create([
            'department_id' => $infra->id,
            'name' => 'Electricity',
            'code' => 'ELEC'
        ]);

        // 4. Create Initial SLA Rules
        SlaRule::create([
            'subdivision_id' => $water->id,
            'priority' => 'Critical',
            'resolution_time_hours' => 24,
            'warning_threshold_hours' => 6
        ]);

        SlaRule::create([
            'subdivision_id' => $electricity->id,
            'priority' => 'High',
            'resolution_time_hours' => 48,
            'warning_threshold_hours' => 12
        ]);
        
        $this->command->info('Database seeded with Super Admin, Departments, Subdivisions, and SLA rules.');
    }
}
