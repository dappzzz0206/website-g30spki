<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pahlawan extends Model
{
    use HasFactory;

    // Tambahkan properti fillable untuk model pahlawan
    protected $fillable = ['nama', 'jabatan', 'inisial'];
}
