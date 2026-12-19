<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timeline extends Model
{
    use HasFactory;

    // Tambahkan baris kode ini untuk membuka izin input data
    protected $fillable = ['waktu', 'judul', 'deskripsi', 'posisi'];
}
