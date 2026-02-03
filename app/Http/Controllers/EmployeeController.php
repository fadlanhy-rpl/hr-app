<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use App\Models\Department;
use Inertia\Inertia;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        // Mengambil data karyawan beserta relasi departemennya
        $employees = Employee::with('department')->get();

        // Mengirim data ke halaman React "Employee/Index"
        return Inertia::render('Employee/Index', [
            'employees' => $employees
        ]);
    }

    // ... di dalam class EmployeeController

    public function create()
    {
        // Mengambil user yang belum punya data employee dan semua departemen
        $users = User::whereDoesntHave('employee')->get();
        $departments = Department::all();

        return Inertia::render('Employee/Create', [
            'users' => $users,
            'departments' => $departments
        ]);
    }

    public function store(Request $request)
    {
        // Validasi data sesuai spesifikasi ERD
        $val = $request->validate([
            'user_id' => 'required|unique:employees,user_id',
            'employee_code' => 'required|unique:employees,employee_code',
            'full_name' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'position' => 'required|string',
            'basic_salary' => 'required|numeric',
            'status' => 'required|string',
            'hire_date' => 'required|date',
        ]);

        Employee::create($val);

        return redirect()->route('employees.index')->with('message', 'Karyawan berhasil ditambahkan!');
    }
}
