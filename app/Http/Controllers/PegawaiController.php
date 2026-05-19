<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Tambahan untuk fitur kunci admin

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::orderBy('created_at', 'desc')->get();
        return view('pegawai.index', compact('pegawais'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required|string',
            'nip'          => 'nullable|unique:pegawais,nip', // NIP boleh kosong, tapi kalau diisi tidak boleh dobel
            'jabatan'      => 'nullable|string', // FITUR BARU: Validasi jabatan
        ]);

        Pegawai::create($request->all());

        return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil ditambahkan!');
    }

    public function destroy(int $id)
    {
        // KUNCI PENGAMAN: Hanya Admin yang bisa menghapus data pegawai
        if (Auth::check() && Auth::user()->role !== 'admin') {
            return redirect()->route('pegawai.index')->with('error', 'Akses Ditolak! Hanya Admin yang diizinkan untuk menghapus data pegawai.');
        }

        Pegawai::findOrFail($id)->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil dihapus!');
    }
}