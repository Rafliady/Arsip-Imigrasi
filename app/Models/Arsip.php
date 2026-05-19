<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    use HasFactory;

    protected $table = 'arsips';

    protected $fillable = [
        'tanggal_input', 
        'nomor_pemohon', 
        'jenis_dokumen', 
        'rak',
        'nama', 
        'tanggal_lahir', 
        'tempat_lahir', 
        'tanggal_permohonan',
        'status'
    ];

    public function lokasiRak()
{
    // Pastikan foreign key-nya benar (misal 'rak_id')
    return $this->belongsTo(Rak::class, 'rak'); 
}
}
