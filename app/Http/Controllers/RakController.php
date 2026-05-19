<?php

namespace App\Http\Controllers;

use App\Models\Rak;
use Illuminate\Http\Request;

class RakController extends Controller
{
    public function index()
    {
        // Menampilkan semua data rak terbaru di atas
        $raks = Rak::orderBy('created_at', 'desc')->get();
        return view('rak.index', compact('raks'));
    }

    public function store(Request $request)
    {
        // Validasi wajib isi
        $request->validate([
            'kode_rak' => 'required|unique:raks,kode_rak',
            'nama_penyimpanan' => 'required',
        ]);

        Rak::create([
            'kode_rak' => $request->kode_rak,
            'nama_penyimpanan' => $request->nama_penyimpanan,
        ]);

        return redirect()->route('rak.index')->with('success', 'Data Rak berhasil ditambahkan!');
    }

    public function destroy(int $id)
    {
        $rak = Rak::findOrFail($id);
        $rak->delete();

        return redirect()->route('rak.index')->with('success', 'Data Rak berhasil dihapus!');
    }
}
