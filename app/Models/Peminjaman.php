<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'tanggal_pinjam', 
        'nomor_pinjam', 
        'nama_pinjam', 
        'tanggal_pemohon', // BARU
        'rak',             // BARU
        'tanggal_kembali', 
        'penyimpan', 
        'peminjam'
    ];
}
