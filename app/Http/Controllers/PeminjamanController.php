<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Arsip;
use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        // Ambil riwayat peminjaman terbaru
        $peminjamans = Peminjaman::orderBy('created_at', 'desc')->get();
        
        // Ambil semua data pegawai untuk dropdown peminjam
        $pegawais = Pegawai::orderBy('nama_pegawai', 'asc')->get();
        
        $sedangDipinjam = Peminjaman::whereNull('tanggal_kembali')->pluck('nomor_pinjam')->toArray();
    
        $arsips = Arsip::with('lokasiRak')
            ->whereNotIn('nomor_pemohon', $sedangDipinjam)
            ->get();
    
    return view('peminjaman.index', compact('peminjamans', 'arsips', 'pegawais'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_pinjam'  => 'required|date',
            'nomor_pinjam'    => 'required',
            'nama_pinjam'     => 'required|string',
            'tanggal_pemohon' => 'required|date',
            'rak'             => 'required|string',
            'peminjam'        => 'required|string', // Mengambil nama dari dropdown pegawai
        ]);

        Peminjaman::create([
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'nomor_pinjam'    => $request->nomor_pinjam,
            'nama_pinjam'     => $request->nama_pinjam,
            'tanggal_pemohon' => $request->tanggal_pemohon,
            'rak'             => $request->rak,
            'penyimpan'       => Auth::user()?->name, 
            'peminjam'        => $request->peminjam,
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Data Peminjaman berhasil dicatat!');
    }

    public function kembalikan(int $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'tanggal_kembali' => Carbon::now() // Set tanggal kembali hari ini
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Arsip telah dikembalikan!');
    }

    public function destroy(int $id)
    {
        Peminjaman::findOrFail($id)->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Data riwayat dihapus!');
    }
}
