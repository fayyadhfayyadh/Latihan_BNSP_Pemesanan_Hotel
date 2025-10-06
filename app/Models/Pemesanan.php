<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pemesanan',
        'nomor_identitas',   
        'jenis_kelamin',
        'tipe_kamar',
        'harga',
        'tanggal_pemesanan',
        'durasi_penginapan',
        'termasuk_breakfast',
        'total_biaya'
    ];
}
