<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\JenisArsip;
use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');
        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');
        $tanggal = $request->input('tanggal'); // FITUR BARU: Tangkap parameter tanggal

        $query = Arsip::query();

        // 1. Filter Pencarian Teks
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomor_pemohon', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhere('jenis_dokumen', 'like', "%{$search}%");
            });
        }

        // 2. Filter Tahun
        if ($tahun) {
            $query->whereYear('tanggal_input', $tahun);
        }

        // 3. Filter Bulan
        if ($bulan) {
            $query->whereMonth('tanggal_input', $bulan);
        }

        // FITUR BARU: Filter Tanggal Spesifik (Per Hari)
        if ($tanggal) {
            $query->whereDate('tanggal_input', $tanggal);
        }

        // 4. Filter Kategori
        if ($kategori == 'hari_ini') {
            $query->whereDate('created_at', Carbon::today());
        } elseif ($kategori == 'selesai') {
            $query->where('status', 'Selesai');
        } elseif ($kategori == 'gagal') {
            $query->where('status', 'Gagal');
        }

        // Paginate 20
        $arsips = $query->orderBy('created_at', 'desc')->paginate(20);
        $jenisArsips = JenisArsip::all(); 
        $raks = Rak::all();               
        
        return view('arsip.index', compact('arsips', 'jenisArsips', 'raks'));
    }

    public function cetak(Request $request)
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');
        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan'); 
        $tanggal = $request->input('tanggal'); // FITUR BARU

        $query = Arsip::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomor_pemohon', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhere('jenis_dokumen', 'like', "%{$search}%");
            });
        }

        if ($tahun) { $query->whereYear('tanggal_input', $tahun); }
        if ($bulan) { $query->whereMonth('tanggal_input', $bulan); }
        if ($tanggal) { $query->whereDate('tanggal_input', $tanggal); } // FITUR BARU

        if ($kategori == 'hari_ini') {
            $query->whereDate('created_at', Carbon::today());
        } elseif ($kategori == 'selesai') {
            $query->where('status', 'Selesai');
        } elseif ($kategori == 'gagal') {
            $query->where('status', 'Gagal');
        }

        $arsips = $query->orderBy('created_at', 'desc')->get();
        return view('arsip.cetak', compact('arsips'));
    }

    public function excel(Request $request)
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');
        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan'); 
        $tanggal = $request->input('tanggal'); // FITUR BARU

        $query = Arsip::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomor_pemohon', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhere('jenis_dokumen', 'like', "%{$search}%");
            });
        }
        
        if ($tahun) { $query->whereYear('tanggal_input', $tahun); }
        if ($bulan) { $query->whereMonth('tanggal_input', $bulan); }
        if ($tanggal) { $query->whereDate('tanggal_input', $tanggal); } // FITUR BARU
        
        if ($kategori == 'hari_ini') {
            $query->whereDate('created_at', \Carbon\Carbon::today());
        } elseif ($kategori == 'selesai') {
            $query->where('status', 'Selesai');
        } elseif ($kategori == 'gagal') {
            $query->where('status', 'Gagal');
        }

        $arsips = $query->orderBy('created_at', 'desc')->get();
        return view('arsip.excel', compact('arsips'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_input'      => 'required|date',
            'nomor_pemohon'      => 'required|unique:arsips,nomor_pemohon',
            'jenis_dokumen'      => 'required|string',
            'nama'               => 'required|string|max:255',
            'tempat_lahir'       => 'nullable|string|max:255',
            'tanggal_lahir'      => 'nullable|date',
            'tanggal_permohonan' => 'nullable|date',
            'rak'                => 'required|string',
        ]);

        $data = $request->all();
        
        // AUTO DETEKSI STATUS BERRDASARKAN JENIS DOKUMEN
        if (stripos($request->jenis_dokumen, 'gagal') !== false) {
            $data['status'] = 'Gagal';
        } else {
            $data['status'] = 'Selesai';
        }

        Arsip::create($data);

        return redirect()->route('arsip.index')->with('success', 'Data Pemohon berhasil diarsipkan!');
    }

    public function destroy(int $id)
    {
        // KUNCI PENGAMAN: Memakai Facade Auth agar IDE/VS Code tidak bingung
        if (Auth::check() && Auth::user()->role !== 'admin') {
            return redirect()->route('arsip.index')->with('error', 'Akses Ditolak! Hanya Admin yang diizinkan untuk menghapus data arsip.');
        }

        Arsip::findOrFail($id)->delete();
        return redirect()->route('arsip.index')->with('success', 'Data Pemohon berhasil dihapus!');
    }

    public function edit(int $id)
    {
        $arsip = Arsip::findOrFail($id);
        $jenisArsips = JenisArsip::all();
        $raks = Rak::all();
        
        return view('arsip.edit', compact('arsip', 'jenisArsips', 'raks'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nomor_pemohon' => 'required|unique:arsips,nomor_pemohon,' . $id,
            'nama'          => 'required',
            'status'        => 'required' 
        ]);

        $arsip = Arsip::findOrFail($id);
        $arsip->update($request->all());

        return redirect()->route('arsip.index')->with('success', 'Data arsip berhasil diperbarui!');
    }

    public function intipSpri(Request $request)
    {
        try {
            $tabel = $request->input('tabel');
            $lihatData = $request->input('lihat_data'); 
            $cari = $request->input('cari');

            if ($tabel && $cari) {
                $dataAsli = DB::connection('spri')
                                ->table($tabel)
                                ->where('nomor_permohonan', 'like', "%{$cari}%")
                                ->orWhere('no_paspor', 'like', "%{$cari}%")
                                ->orWhere('nama_lengkap', 'like', "%{$cari}%")
                                ->get();
                return response()->json([
                    'PESAN' => "Hasil pencarian '{$cari}' di tabel {$tabel}:",
                    'DATA' => $dataAsli
                ]);
            }

            if ($tabel && $lihatData) {
                $dataAsli = DB::connection('spri')
                                ->table($tabel)
                                ->orderBy('tanggal_permohonan', 'desc') 
                                ->limit(5)
                                ->get();
                return response()->json([
                    'PESAN' => "Ini 5 contoh data terbaru dari tabel " . $tabel,
                    'DATA' => $dataAsli
                ]);
            }

            if ($tabel) {
                $kolom = DB::connection('spri')->select("SHOW COLUMNS FROM {$tabel}");
                return response()->json([
                    'PESAN' => "Ini daftar kolom di tabel: " . $tabel,
                    'KOLOM' => $kolom
                ]);
            }

            $semuaTabel = DB::connection('spri')->select('SHOW TABLES');
            return response()->json([
                'PESAN' => "Berhasil Konek! Ini daftar semua tabel:",
                'TABEL' => $semuaTabel
            ]);

        } catch (\Exception $e) {
            return response()->json(['ERROR' => 'Gagal konek ke SPRI: ' . $e->getMessage()]);
        }
    }

    public function cekSpri(string $nomor)
    {
        try {
            $nomorBersih = preg_replace('/[^a-zA-Z0-9]/', '', $nomor);
            $targetTabel = ['view_spri_pasporselesai', 'nxt_spri_paspors'];
            $data = null;

            foreach ($targetTabel as $tabel) {
                $data = DB::connection('spri')
                            ->table($tabel)
                            ->where('nomor_permohonan', $nomorBersih)
                            ->orWhere('no_paspor', $nomorBersih)
                            ->orWhere('nomor_register', $nomorBersih)
                            ->orWhere('kode_billing', $nomorBersih)
                            ->first();
                
                if ($data) {
                    break;
                }
            }

            if (!$data) {
                $nomorAlternatif = null;
                if (str_starts_with($nomorBersih, '1558')) {
                    $nomorAlternatif = '1559' . substr($nomorBersih, 4); 
                } elseif (str_starts_with($nomorBersih, '1559')) {
                    $nomorAlternatif = '1558' . substr($nomorBersih, 4); 
                }

                if ($nomorAlternatif) {
                    foreach ($targetTabel as $tabel) {
                        $data = DB::connection('spri')
                                    ->table($tabel)
                                    ->where('nomor_permohonan', $nomorAlternatif)
                                    ->first();
                        if ($data) break;
                    }
                }
            }

            if (!$data && is_numeric($nomorBersih) && strlen($nomorBersih) >= 5) {
                $digitAkhir = substr($nomorBersih, -6); 
                foreach ($targetTabel as $tabel) {
                    $data = DB::connection('spri')
                                    ->table($tabel)
                                    ->where('nomor_permohonan', 'LIKE', '%' . $digitAkhir)
                                    ->first();
                    if ($data) break;
                }
            }

            if ($data) {
                return response()->json(['status' => 'success', 'data' => $data]);
            }
            
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan! Pastikan nomor benar.']);
            
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal koneksi ke database SPRI!']);
        }
    }
}