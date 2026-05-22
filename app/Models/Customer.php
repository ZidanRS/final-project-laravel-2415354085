<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    // Mengizinkan kolom-kolom ini diisi secara massal (Mass Assignment)
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];
}