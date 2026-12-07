<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananPpf extends Model
{
    protected $table = 'layanan_ppfs';

    protected $fillable = [
        'nama_layanan',
        'jenis_kendaraan',
        'deskripsi',
        'durasi',
        'harga',
        'gambar',
        'garansi',
        'status',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'status' => 'boolean',
    ];
}