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
        Schema::table('peminjamans', function (Blueprint $table) {
        $table->date('tanggal_pemohon')->nullable()->after('nama_pinjam');
        $table->string('rak')->nullable()->after('tanggal_pemohon');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
        $table->dropColumn(['tanggal_pemohon', 'rak']);
    });
    }
};
