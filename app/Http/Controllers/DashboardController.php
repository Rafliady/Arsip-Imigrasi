<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Rak;
use App\Models\Pegawai;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan Halaman Dashboard Utama
     */
    public function index(Request $request)
    {
        // JURUS PAKSA WNI: Kunci bahasa Carbon ke Indonesia
        Carbon::setLocale('id');
        $now = Carbon::now();

        // Statistik Utama untuk Dashboard (Tidak Berubah)
        $totalArsip    = Arsip::count();
        $arsipHariIni  = Arsip::whereDate('created_at', Carbon::today())->count();
        $arsipBulanIni = Arsip::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count();
        $arsipTahunIni = Arsip::whereYear('created_at', $now->year)->count();
        
        $totalRak      = Rak::count();
        $totalPinjam   = Peminjaman::whereNull('tanggal_kembali')->count();
        $totalPegawai  = Pegawai::count();
        $arsipSelesai  = Arsip::where('status', 'Selesai')->count();
        $arsipGagal    = Arsip::where('status', 'Gagal')->count();

        // ---------------------------------------------------
        // LOGIKA BARU: Filter Grafik Bulan & Tahun
        // ---------------------------------------------------
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $labels = [];
        $values = [];
        $titleGrafik = "Tren Arsip Masuk (7 Hari Terakhir)"; // Default Judul

        // Jika user melakukan pencarian (Filter Bulan & Tahun)
        if ($bulan && $tahun) {
            // Hitung jumlah hari dalam bulan yang dicari
            $daysInMonth = Carbon::createFromDate($tahun, $bulan)->daysInMonth;
            
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $date = Carbon::createFromDate($tahun, $bulan, $i);
                // PERBAIKAN: Menggunakan translatedFormat agar bulan menjadi bahasa Indonesia
                $labels[] = $date->translatedFormat('d M'); 
                $values[] = Arsip::whereDate('created_at', $date)->count();
            }
            
            // Ubah judul sesuai bulan yang dicari
            $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y');
            $titleGrafik = "Tren Arsip Masuk - " . $namaBulan;
        } else {
            // Default: Tampilkan 7 Hari Terakhir jika tidak ada pencarian
            $bulan = $now->month; 
            $tahun = $now->year;  
            
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                // PERBAIKAN: Menggunakan translatedFormat agar bulan menjadi bahasa Indonesia
                $labels[] = $date->translatedFormat('d M');
                $values[] = Arsip::whereDate('created_at', $date)->count();
            }
        }

        return view('welcome', compact(
            'totalArsip', 'arsipHariIni', 'arsipBulanIni', 'arsipTahunIni',
            'totalRak', 'totalPinjam', 'totalPegawai', 'arsipSelesai', 'arsipGagal',
            'labels', 'values', 'bulan', 'tahun', 'titleGrafik'
        ));
    }

    /**
     * Menampilkan Halaman Detail Analisa Tren
     */
    public function trenDetail()
    {
        // JURUS PAKSA WNI: Kunci bahasa Carbon ke Indonesia
        Carbon::setLocale('id');

        $totalArsip = Arsip::count();
        $arsipHariIni = Arsip::whereDate('created_at', Carbon::today())->count();

        $grafikLabels = [];
        $grafikData = [];
        $maxCount = 0;
        $hariTersibuk = "";

        // Hitung data per hari untuk 7 hari terakhir
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Arsip::whereDate('created_at', $date)->count();
            
            // isoFormat otomatis mendeteksi locale 'id' yang diset di atas (cth: Senin, 18 Mei)
            $label = $date->isoFormat('dddd, D MMM');
            $grafikLabels[] = $label;
            $grafikData[] = $count;

            if ($count >= $maxCount) {
                $maxCount = $count;
                $hariTersibuk = $label;
            }
        }

        return view('dashboard.tren_detail', compact(
            'totalArsip', 'arsipHariIni', 'maxCount', 'hariTersibuk', 
            'grafikLabels', 'grafikData'
        ));
    }
}