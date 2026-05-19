@extends('layout.admin')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('error'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak!',
            text: '{{ session("error") }}',
            confirmButtonColor: '#d33'
        });
    });
</script>
@endif

@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            showConfirmButton: false,
            timer: 2000
        });
    });
</script>
@endif

<div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
    <h5 class="fw-bold mb-4"><i class="bi bi-file-earmark-plus-fill text-primary me-2"></i>Input Data Arsip Pemohon</h5>
    
    <form action="{{ route('arsip.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold text-secondary small">Tanggal Input</label>
                <input type="date" name="tanggal_input" class="form-control bg-light" value="{{ date('Y-m-d') }}" readonly required>
            </div>
            
            <div class="col-md-3">
                <label class="form-label fw-bold text-secondary small">Nomor Pemohon</label>
                <div class="input-group">
                    <input type="text" name="nomor_pemohon" id="nomor_pemohon" class="form-control" placeholder="No. SPRI..." required>
                    <button class="btn btn-warning fw-bold" type="button" onclick="tarikDataSpri()" title="Tarik dari SPRI">
                        <i class="bi bi-cloud-arrow-down-fill text-dark"></i>
                    </button>
                </div>
                @error('nomor_pemohon')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="col-md-3">
                <label class="form-label fw-bold text-secondary small">Jenis Dokumen</label>
                <select name="jenis_dokumen" id="jenis_dokumen" class="form-select" required>
                    <option value="">-- Pilih Jenis --</option>
                    @foreach($jenisArsips as $jenis)
                        <option value="{{ $jenis->nama_jenis }}">{{ $jenis->nama_jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold text-secondary small">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Pemohon" required>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold text-secondary small">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" placeholder="Contoh: Wonosobo" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold text-secondary small">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold text-secondary small">Tanggal Permohonan</label>
                <input type="date" name="tanggal_permohonan" id="tanggal_permohonan" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold text-secondary small">Lokasi Rak</label>
                <select name="rak" class="form-select" required>
                    <option value="">-- Pilih Rak --</option>
                    @foreach($raks as $rak)
                        <option value="{{ $rak->kode_rak }} - {{ $rak->nama_penyimpanan }}">
                            {{ $rak->kode_rak }} ({{ $rak->nama_penyimpanan }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary fw-bold px-4">
                <i class="bi bi-save me-2"></i>Simpan Arsip
            </button>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm p-4 rounded-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-folder-fill text-success me-2"></i>Daftar Arsip Masuk</h5>
        
        <div class="d-flex gap-2" style="max-width: 800px; width: 100%;">
            <form action="{{ route('arsip.index') }}" method="GET" class="d-flex flex-grow-1 gap-2">
                @if(request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                
                <input type="date" name="tanggal" class="form-control" style="max-width: 150px;" value="{{ request('tanggal') }}" title="Cari per Tanggal">
                
                <select name="bulan" class="form-select" style="max-width: 140px;">
                    <option value="">Semua Bln</option>
                    <option value="01" {{ request('bulan') == '01' ? 'selected' : '' }}>Januari</option>
                    <option value="02" {{ request('bulan') == '02' ? 'selected' : '' }}>Februari</option>
                    <option value="03" {{ request('bulan') == '03' ? 'selected' : '' }}>Maret</option>
                    <option value="04" {{ request('bulan') == '04' ? 'selected' : '' }}>April</option>
                    <option value="05" {{ request('bulan') == '05' ? 'selected' : '' }}>Mei</option>
                    <option value="06" {{ request('bulan') == '06' ? 'selected' : '' }}>Juni</option>
                    <option value="07" {{ request('bulan') == '07' ? 'selected' : '' }}>Juli</option>
                    <option value="08" {{ request('bulan') == '08' ? 'selected' : '' }}>Agustus</option>
                    <option value="09" {{ request('bulan') == '09' ? 'selected' : '' }}>September</option>
                    <option value="10" {{ request('bulan') == '10' ? 'selected' : '' }}>Oktober</option>
                    <option value="11" {{ request('bulan') == '11' ? 'selected' : '' }}>November</option>
                    <option value="12" {{ request('bulan') == '12' ? 'selected' : '' }}>Desember</option>
                </select>

                <select name="tahun" class="form-select" style="max-width: 120px;">
                    <option value="">Semua Thn</option>
                    @php $tahunSekarang = date('Y'); @endphp
                    @for($i = $tahunSekarang; $i >= 2023; $i--)
                        <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>

                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari data..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(request('search') || request('kategori') || request('tahun') || request('bulan') || request('tanggal'))
                        <a href="{{ route('arsip.index') }}" class="btn btn-outline-danger" title="Reset Semua Filter">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>

            <div class="d-flex gap-2">
                <a href="{{ route('arsip.cetak', request()->all()) }}" target="_blank" class="btn btn-danger d-flex align-items-center" title="Cetak PDF">
                    <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                </a>
                
                <a href="{{ route('arsip.excel', request()->all()) }}" target="_blank" class="btn btn-success d-flex align-items-center" title="Download Excel">
                    <i class="bi bi-file-earmark-excel me-1"></i> Excel
                </a>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle text-nowrap">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal Input</th>
                    <th>Nama</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Nomor Permohonan</th>
                    <th>Tanggal Permohonan</th>
                    <th>Jenis Dokumen</th>
                    <th>Lokasi Rak</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($arsips as $index => $arsip)
                <tr>
                    <td>{{ $arsips->firstItem() + $index }}</td>
                    <td>{{ $arsip->tanggal_input ? \Carbon\Carbon::parse($arsip->tanggal_input)->format('d/m/Y') : '-' }}</td>
                    <td class="fw-bold text-dark">{{ $arsip->nama }}</td>
                    <td>{{ $arsip->tempat_lahir }}</td>
                    <td>{{ $arsip->tanggal_lahir ? \Carbon\Carbon::parse($arsip->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                    <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">{{ $arsip->nomor_pemohon }}</span></td>
                    <td>{{ $arsip->tanggal_permohonan ? \Carbon\Carbon::parse($arsip->tanggal_permohonan)->format('d/m/Y') : '-' }}</td>
                    <td><span class="badge bg-secondary">{{ $arsip->jenis_dokumen ?? '-' }}</span></td>
                    <td><i class="bi bi-archive-fill text-warning me-1"></i> {{ $arsip->rak ?? '-' }}</td>
                    <td class="text-center">
                        @if($arsip->status == 'Aman' || $arsip->status == 'Selesai')
                            <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $arsip->status }}</span>
                        @elseif($arsip->status == 'Rusak')
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Rusak</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">{{ $arsip->status ?? 'Gagal' }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('arsip.edit', $arsip->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Data">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            
                            @if(\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->role === 'admin')
                                <form action="{{ route('arsip.destroy', $arsip->id) }}" method="POST" id="form-hapus-{{ $arsip->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="konfirmasiHapus({{ $arsip->id }})" title="Hapus Data">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center text-muted py-4">Belum ada data arsip pemohon.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top flex-wrap gap-2">
        <div class="text-muted small">
            Menampilkan data ke-<strong>{{ $arsips->firstItem() ?? 0 }}</strong> sampai <strong>{{ $arsips->lastItem() ?? 0 }}</strong> dari total <strong>{{ $arsips->total() }}</strong> arsip
        </div>
        <div>
            {{ $arsips->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script>
    // Fungsi Konfirmasi Hapus
    function konfirmasiHapus(id) {
        Swal.fire({
            title: 'Yakin mau dihapus?',
            text: "Data arsip ini akan hilang permanen lho!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-hapus-' + id).submit();
            }
        })
    }

    // Fungsi Tarik Data SPRI
    function tarikDataSpri() {
        let nomor = document.getElementById('nomor_pemohon').value;
        
        if(!nomor) { 
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Isi Nomor Permohonan dulu brok!'
            });
            return; 
        }

        let btn = event.currentTarget;
        let originalContent = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm text-dark"></span>';

        fetch('/api/cek-spri/' + nomor)
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    document.getElementById('nomor_pemohon').value = data.data.nomor_permohonan; 
                    document.getElementById('nama').value = data.data.nama_lengkap;
                    document.getElementById('tempat_lahir').value = data.data.tempat_lahir;
                    
                    if(data.data.tanggal_lahir) {
                        document.getElementById('tanggal_lahir').value = data.data.tanggal_lahir.split(' ')[0];
                    }
                    if(data.data.tanggal_permohonan) {
                        document.getElementById('tanggal_permohonan').value = data.data.tanggal_permohonan.split(' ')[0];
                    }
                    
                    // Notifikasi Toast Cantik di pojok atas
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                    });
                    Toast.fire({
                        icon: 'success',
                        title: 'Data SPRI berhasil ditarik!'
                    });

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Tidak Ditemukan',
                        text: data.message
                    });
                }
            })
            .catch(err => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error Sistem',
                    text: 'Terjadi kesalahan sistem saat menarik data.'
                });
            })
            .finally(() => {
                btn.innerHTML = originalContent;
            });
    }
</script>
@endsection