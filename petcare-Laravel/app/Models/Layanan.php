<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan'; // Pastikan sesuai dengan tabel database
    protected $fillable = ['name', 'deskripsi', 'durasi', 'harga']; // Kolom yang bisa diisi
}
