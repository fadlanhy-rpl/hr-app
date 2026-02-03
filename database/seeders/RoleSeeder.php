<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['role_name' => 'Admin'],
            ['role_name' => 'HR'],
            ['role_name' => 'HR Ops'],
            ['role_name' => 'HRD'],
            ['role_name' => 'Manager'],
            ['role_name' => 'Employee'],
        ]; // Daftar sesuai spesifikasi ERD

        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }
    }
}
