<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // Mengizinkan kolom ini diisi secara massal (mass assignment)
    protected $fillable = ['role_name'];

    // Relasi: Satu Role bisa dimiliki oleh banyak User
    public function users()
    {
        return $this->hasMany(User::class);
    }
}