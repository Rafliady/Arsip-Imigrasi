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

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-person-plus-fill text-primary me-2"></i>Tambah Pegawai</h5>
            
            <form action="{{ route('pegawai.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary">NIP (Opsional)</label>
                    <input type="text" name="nip" class="form-control" placeholder="Contoh NIP Pegawai">
                    @error('nip')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Nama Lengkap</label>
                    <input type="text" name="nama_pegawai" class="form-control" placeholder="Nama Pegawai Kanim" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Kepala Subseksi..." required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    <i class="bi bi-save me-2"></i>Simpan Data
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
            <h5 class="fw-bold mb-4"><i class="bi bi-people-fill text-success me-2"></i>Daftar Pegawai</h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIP</th>
                            <th>Nama Pegawai</th>
                            <th>Jabatan</th> <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pegawais as $index => $pegawai)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($pegawai->nip)
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">{{ $pegawai->nip }}</span>
                                @else
                                    <span class="text-muted fst-italic">-</span>
                                @endif
                            </td>
                            <td class="fw-medium">{{ $pegawai->nama_pegawai }}</td>
                            
                            <td>
                                @if($pegawai->jabatan)
                                    {{ $pegawai->jabatan }}
                                @else
                                    <span class="text-muted fst-italic">-</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <form action="{{ route('pegawai.destroy', $pegawai->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data pegawai ini?');">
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
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data pegawai.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection