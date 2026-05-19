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
        Schema::table('tables', function (Blueprint $table) {
            // Tambah role di tabel users bawaan Laravel
    Schema::table('users', function (Blueprint $table) {
        $table->string('role')->default('petugas')->after('email');
    });

    // Tambah jenis dokumen di tabel arsips
    Schema::table('arsips', function (Blueprint $table) {
        $table->string('jenis_dokumen')->nullable()->after('nomor_pemohon');
    });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
