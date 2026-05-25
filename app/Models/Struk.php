<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Struk extends Model
{
    protected $fillable = [
        'nama_toko', 
        'tanggal', 
        'waktu', 
        'total_harga', 
        'item_details', 
        'kategori', 
        'gambar_path'
    ];
}