<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'employee_code',
        'full_name',
        'department_id',
        'position',
        'basic_salary',
        'status',
        'hire_date'
    ]; //
}
