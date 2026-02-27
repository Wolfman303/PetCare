<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products'; // Pastikan sesuai dengan tabel database
    protected $fillable = ['name', 'kategori', 'kategori', 'stok', 'harga', 'deskripsi']; // Kolom yang bisa diisi
}
