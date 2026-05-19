@extends('layout.admin')

@section('content')

<!-- 1. CSS Select2 & Theme -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

<style>
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 8px !important;
        border: 1px solid #dee2e6 !important;
        height: 38px !important;
        line-height: 1.5 !important;
    }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
    }
</style>

<div class="container-fluid p-0">
    <!-- BAGIAN ATAS: Form Input Peminjaman -->
    <div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
        <h5 class="fw-bold mb-4"><i class="bi bi-journal-arrow-up text-warning me-2"></i>Catat Peminjaman Arsip</h5>
        
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf
            <div class="row g-3 align-items-end">
                <!-- 1. Tanggal Pinjam -->
                <div class="col-md-2">
                    <label class="form-label fw-bold text-secondary small">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}" readonly required>
                </div>
                
                <!-- 2. Nomor Peminjaman (Searchable Dropdown) -->
                <div class="col-md-3">
                    <label class="form-label fw-bold text-secondary small">Nomor Peminjaman</label>
                    <!-- Perhatikan penambahan class 'select2-searchable' di sini -->
                    <select name="nomor_pinjam" id="select_nomor" class="form-select select2-searchable" required>
    <option value="">-- Cari Nomor Arsip --</option>
    @foreach($arsips as $arsip)
        <!-- PERHATIKAN: Kutip ganda sudah dibersihkan dan format tanggal sudah distandarkan -->
        <option value="{{ $arsip->nomor_pemohon }}" 
                data-nama="{{ $arsip->nama }}" 
                data-tgl="{{ \Carbon\Carbon::parse($arsip->tanggal_permohonan)->format('Y-m-d') }}" 
                data-rak="{{ $arsip->lokasiRak->nama_rak ?? $arsip->rak }}">
            {{ $arsip->nomor_pemohon }}
        </option>
    @endforeach
</select>
                </div>
                
                <!-- 3. Nama Pemohon -->
                <div class="col-md-3">
                    <label class="form-label fw-bold text-secondary small">Nama Pemohon</label>
                    <input type="text" name="nama_pinjam" id="res_nama" class="form-control bg-light" placeholder="Otomatis terisi..." required readonly>
                </div>
                
                <!-- 4. Tanggal Pemohon -->
                <div class="col-md-2">
                    <label class="form-label fw-bold text-secondary small">Tanggal Pemohon</label>
                    <input type="date" name="tanggal_pemohon" id="res_tgl" class="form-control bg-light" required readonly>
                </div>
                
                <!-- 5. Penyimpanan Rak -->
                <div class="col-md-2">
                    <label class="form-label fw-bold text-secondary small">Penyimpanan Rak</label>
                    <input type="text" name="rak" id="res_rak" class="form-control bg-light" placeholder="Otomatis terisi..." required>
                </div>

                <!-- 6. Peminjam (Diubah Menjadi Dropdown dari Pegawai) -->
                <div class="col-md-12 mt-3">
                    <label class="form-label fw-bold text-secondary small">Nama Peminjam (Pihak Dalam Kanim)</label>
                    <!-- Menggunakan Select2 juga agar gampang dicari -->
                    <select name="peminjam" class="form-select select2-searchable" required>
                        <option value="">-- Pilih Pegawai yang Meminjam --</option>
                        @foreach($pegawais as $pegawai)
                            <option value="{{ $pegawai->nama_pegawai }}">{{ $pegawai->nama_pegawai }} - {{ $pegawai->jabatan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-warning text-dark fw-bold px-4">
                    <i class="bi bi-save me-2"></i>Catat Peminjaman
                </button>
            </div>
        </form>
    </div>

    <!-- BAGIAN BAWAH: Tabel Riwayat Peminjaman -->
    <div class="card border-0 shadow-sm p-4 rounded-4">
        <h5 class="fw-bold mb-4"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pinjam & Kembali</h5>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tgl Pinjam</th>
                        <th>No & Nama Arsip</th>
                        <th>Tgl Mohon & Rak</th>
                        <th>Peminjam</th>
                        <th>Petugas (Login)</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-muted">{{ \Carbon\Carbon::parse($row->tanggal_pinjam)->format('d/m/Y') }}</td>
                        <td>
                            <div class="fw-bold text-primary">{{ $row->nomor_pinjam }}</div>
                            <small class="text-muted">{{ $row->nama_pinjam }}</small>
                        </td>
                        <td>
                            <small class="d-block">Mohon: {{ \Carbon\Carbon::parse($row->tanggal_pemohon)->format('d/m/Y') }}</small>
                            <small class="text-muted"><i class="bi bi-archive-fill text-warning"></i> {{ $row->rak ?? '-' }}</small>
                        </td>
                        <td class="fw-bold text-dark">{{ $row->peminjam }}</td>
                        <td><span class="badge bg-secondary">{{ $row->penyimpan }}</span></td>
                        <td class="text-center">
                            @if($row->tanggal_kembali)
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                    Kembali ({{ \Carbon\Carbon::parse($row->tanggal_kembali)->format('d/m/Y') }})
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                    Belum Kembali
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                @if(is_null($row->tanggal_kembali))
                                <form action="{{ route('peminjaman.kembali', $row->id) }}" method="POST" onsubmit="return confirm('Berkas sudah dikembalikan ke rak?');">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-success" title="Tandai Sudah Kembali">
                                        <i class="bi bi-check-circle-fill"></i>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('peminjaman.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Data">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada riwayat peminjaman arsip.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SCRIPT AJAIB UNTUK AUTO-FILL -->
<!-- Pastikan jQuery dimuat SEBELUM Select2 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // 1. Inisialisasi Pencarian Select2
        // Hanya elemen dengan class .select2-searchable yang akan berubah jadi form pencarian
        $('.select2-searchable').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });

        // 2. Script Auto-Fill menggunakan jQuery (Lebih aman)
        // Saat dropdown nomor arsip berubah, fungsi ini akan menarik data-nya
        $('#select_nomor').on('change', function() {
            // Ambil elemen <option> yang sedang dipilih
            const selectedOption = $(this).find(':selected');
            
            // Tarik data atribut
            const nama = selectedOption.data('nama');
            const tgl  = selectedOption.data('tgl');
            const rak  = selectedOption.data('rak');

            // Isi otomatis ke form. Jika kosong (misal pilih opsi "-- Cari --"), maka kosongkan.
            $('#res_nama').val(nama || '');
            $('#res_tgl').val(tgl || '');
            $('#res_rak').val(rak || '');
        });
    });
</script>
@endsection