@extends('layout.admin')

@section('content')
<div class="row g-4">
    <!-- BAGIAN KIRI: Form Input -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-tags-fill text-primary me-2"></i>Tambah Jenis Arsip</h5>
            
            <form action="{{ route('jenis-arsip.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Nama Jenis Arsip</label>
                    <input type="text" name="nama_jenis" class="form-control" placeholder="Contoh: Beda Data / Gagal Cetak" required>
                    @error('nama_jenis')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    <i class="bi bi-save me-2"></i>Simpan Jenis
                </button>
            </form>
        </div>
    </div>

    <!-- BAGIAN KANAN: Tabel Data -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
            <h5 class="fw-bold mb-4"><i class="bi bi-list-ul text-success me-2"></i>Daftar Jenis Arsip</h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Jenis Arsip</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jenisArsips as $index => $jenis)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-medium">{{ $jenis->nama_jenis }}</td>
                            <td class="text-center">
                                <form action="{{ route('jenis-arsip.destroy', $jenis->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jenis arsip ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Belum ada data jenis arsip.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection