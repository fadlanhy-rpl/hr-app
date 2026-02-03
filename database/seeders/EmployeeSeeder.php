<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Employee::create([
            'user_id' => 1, // Admin yang sudah kita buat sebelumnya
            'employee_code' => 'EMP001',
            'full_name' => 'Administrator Utama',
            'position' => 'IT Manager',
            'basic_salary' => 15000000,
            'status' => 'Active',
            'hire_date' => now(),
        ]); // Mengisi data inti karyawan sesuai ERD
    }
}
