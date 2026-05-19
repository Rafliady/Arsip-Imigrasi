<?php

namespace App\Http\Controllers;
use App\Models\JenisArsip;

use Illuminate\Http\Request;

class JenisArsipController extends Controller
{
    public function index()
    {
        $jenisArsips = JenisArsip::orderBy('created_at', 'desc')->get();
        return view('jenis-arsip.index', compact('jenisArsips'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_jenis' => 'required|unique:jenis_arsips,nama_jenis']);
        JenisArsip::create($request->all());
        return redirect()->route('jenis-arsip.index')->with('success', 'Jenis Arsip berhasil ditambahkan!');
    }

    public function destroy(int $id)
    {
        JenisArsip::findOrFail($id)->delete();
        return redirect()->route('jenis-arsip.index')->with('success', 'Jenis Arsip dihapus!');
    }
}
