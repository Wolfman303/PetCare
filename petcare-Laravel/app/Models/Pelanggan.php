<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan'; // Pastikan sesuai dengan tabel database
    protected $fillable = ['name', 'email', 'nameHewan', 'jenisHewan', 'kontak', 'transaksi']; // Kolom yang bisa diisi
}