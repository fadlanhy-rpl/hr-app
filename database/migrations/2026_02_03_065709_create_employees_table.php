<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id(); // Primary Key

            // Relasi ke User (Wajib ada karena satu karyawan punya satu akun login)
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->onDelete('cascade'); //

            // Data Identitas Kerja
            $table->string('employee_code')->unique(); // NIP atau Kode Karyawan
            $table->string('full_name'); // Nama Lengkap

            // Relasi ke Department (Gunakan nullable() agar aman jika belum ditentukan)
            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->onDelete('set null'); //

            $table->string('position'); // Jabatan
            $table->decimal('basic_salary', 15, 2); // Gaji Pokok
            $table->string('status'); // Active, Probation, Resigned
            $table->date('hire_date'); // Tanggal Bergabung

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
