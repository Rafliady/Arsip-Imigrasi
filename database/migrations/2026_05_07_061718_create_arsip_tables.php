<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel Arsip Pemohon
    Schema::create('arsips', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal_input');
        $table->string('nomor_pemohon')->unique();
        $table->string('nama');
        $table->date('tanggal_lahir');
        $table->string('tempat_lahir');
        $table->date('tanggal_permohonan');
        $table->timestamps();
    });

    // Tabel Rak/Kontainer
    Schema::create('raks', function (Blueprint $table) {
        $table->id();
        $table->string('kode_rak');
        $table->string('nama_penyimpanan');
        $table->timestamps();
    });

    // Tabel Pegawai
    Schema::create('pegawais', function (Blueprint $table) {
        $table->id();
        $table->string('nama_pegawai');
        $table->string('nip')->nullable();
        $table->timestamps();
    });

    // Tabel Peminjaman
    Schema::create('peminjamans', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal_pinjam');
        $table->string('nomor_pinjam');
        $table->string('nama_pinjam');
        $table->date('tanggal_kembali')->nullable();
        $table->string('penyimpan');
        $table->string('peminjam');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arsip_tables');
    }
};
