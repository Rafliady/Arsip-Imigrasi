@extends('layout.admin')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Tambah Rak Baru</h5>
            
            <form action="{{ route('rak.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary">Kode Rak</label>
                    <input type="text" name="kode_rak" class="form-control" placeholder="Contoh: A-01" required>
                    @error('kode_rak')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Nama Penyimpanan</label>
                    <input type="text" name="nama_penyimpanan" class="form-control" placeholder="Contoh: Lemari Arsip 1" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    <i class="bi bi-save me-2"></i>Simpan Rak
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
            <h5 class="fw-bold mb-4"><i class="bi bi-box-seam-fill text-success me-2"></i>Daftar Rak Arsip</h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Rak</th>
                            <th>Nama Penyimpanan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($raks as $index => $rak)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">{{ $rak->kode_rak }}</span></td>
                            <td>{{ $rak->nama_penyimpanan }}</td>
                            <td class="text-center">
                                <form action="{{ route('rak.destroy', $rak->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus rak ini?');">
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
                            <td colspan="4" class="text-center text-muted py-4">Belum ada data rak yang ditambahkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection