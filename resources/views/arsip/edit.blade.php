@extends('layout.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Data Arsip</h5>
                    <a href="{{ route('arsip.index') }}" class="btn btn-light btn-sm">Kembali</a>
                </div>

                <form action="{{ route('arsip.update', $arsip->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Tanggal Input</label>
                            <input type="date" name="tanggal_input" class="form-control" value="{{ $arsip->tanggal_input }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nomor Pemohon</label>
                            <input type="text" name="nomor_pemohon" class="form-control" value="{{ $arsip->nomor_pemohon }}" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold small">Nama Pemohon</label>
                            <input type="text" name="nama" class="form-control" value="{{ $arsip->nama }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Jenis Dokumen</label>
                            <select name="jenis_dokumen" class="form-select">
                                @foreach($jenisArsips as $j)
                                    <option value="{{ $j->nama_jenis }}" {{ $arsip->jenis_dokumen == $j->nama_jenis ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Lokasi Rak</label>
                            <select name="rak" class="form-select">
                                @foreach($raks as $r)
                                    <option value="{{ $r->kode_rak }} - {{ $r->nama_penyimpanan }}" {{ $arsip->rak == ($r->kode_rak . ' - ' . $r->nama_penyimpanan) ? 'selected' : '' }}>{{ $r->kode_rak }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold small text-danger">Status Berkas</label>
                            <select name="status" class="form-select border-danger">
                                <option value="Aman" {{ $arsip->status == 'Aman' ? 'selected' : '' }}>Aman (Tersedia)</option>
                                <option value="Rusak" {{ $arsip->status == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                <option value="Hilang" {{ $arsip->status == 'Hilang' ? 'selected' : '' }}>Hilang</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold mt-4">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection