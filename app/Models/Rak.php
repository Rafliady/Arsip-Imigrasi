<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rak extends Model
{
    // Pastikan nama tabelnya dikunci sekalian biar aman seperti error sebelumnya
    protected $table = 'raks';

    // Tambahkan baris ini brok supaya Laravel ngasih izin insert data:
    protected $fillable = [
        'kode_rak', 
        'nama_penyimpanan'
    ];
}
