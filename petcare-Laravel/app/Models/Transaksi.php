<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi'; // Pastikan sesuai dengan tabel database
    protected $fillable = ['pelanggan', 'jenis', 'total']; // Kolom yang bisa diisi

    protected $casts = [
        'created_at' => 'date:Y-m-d', 
    ];

    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d');
    }
}
