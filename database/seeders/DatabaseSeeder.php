<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::create([
            'name'       => 'PALEMBANG',
            'is_active'  => true,
            'created_by' => 'System',
        ]);

        $agency = Agency::create([
            'name'       => 'PT. MITRA TELEKOM',
            'pic_name'   => 'Budi Santoso',
            'phone'      => '081234567890',
            'is_active'  => true,
            'created_by' => 'System',
        ]);

        // 1. Akun Region
        User::create([
            'name'       => 'Admin Region Sumbagsel',
            'email'      => 'region@qcbilling.test',
            'password'   => Hash::make('password'),
            'role'       => User::ROLE_REGION,
            'branch_id'  => null,
            'agency_id'  => null,
            'is_active'  => true,
            'created_by' => 'System',
        ]);

        // 2. Akun Admin Branch
        User::create([
            'name'       => 'Admin Branch Palembang',
            'email'      => 'branch@qcbilling.test',
            'password'   => Hash::make('password'),
            'role'       => User::ROLE_BRANCH,
            'branch_id'  => $branch->id,
            'agency_id'  => null,
            'is_active'  => true,
            'created_by' => 'System',
        ]);

        // 3. Akun Agency (SPV)
        User::create([
            'name'       => 'SPV Agency Mitra',
            'email'      => 'agency@qcbilling.test',
            'password'   => Hash::make('password'),
            'role'       => User::ROLE_AGENCY,
            'branch_id'  => $branch->id,
            'agency_id'  => $agency->id,
            'is_active'  => true,
            'created_by' => 'System',
        ]);
    }
}