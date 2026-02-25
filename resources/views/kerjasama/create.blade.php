@extends('layouts.app')

@section('title', 'Tambah Kerjasama - Sistem Akreditasi')

@section('content')
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0"><i class="fas fa-handshake me-3"></i>Tambah Kerjasama Baru</h2>
                <p class="mb-0 opacity-75">Isi form berikut untuk menambahkan data kerjasama</p>
            </div>
            <a href="{{ route('kerjasama.index') }}" class="btn btn-light btn-lg">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('kerjasama.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Lembaga Mitra <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('lembaga_mitra') is-invalid @enderror" 
                               name="lembaga_mitra" value="{{ old('lembaga_mitra') }}" 
                               placeholder="Contoh: Mikrotik Academy" required>
                        @error('lembaga_mitra')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Waktu/Durasi</label>
                        <input type="text" class="form-control @error('waktu_durasi') is-invalid @enderror" 
                               name="waktu_durasi" value="{{ old('waktu_durasi') }}" 
                               placeholder="Contoh: 2019 / 3 Tahun">
                        @error('waktu_durasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold d-block">Tingkat Kerjasama <span class="text-danger">*</span></label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tingkat_internasional" value="1" 
                               {{ old('tingkat_internasional') ? 'checked' : '' }}>
                        <label class="form-check-label"><i class="fas fa-globe text-danger me-1"></i>Internasional</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tingkat_nasional" value="1" 
                               {{ old('tingkat_nasional') ? 'checked' : '' }}>
                        <label class="form-check-label"><i class="fas fa-flag text-primary me-1"></i>Nasional</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tingkat_lokal" value="1" 
                               {{ old('tingkat_lokal') ? 'checked' : '' }}>
                        <label class="form-check-label"><i class="fas fa-map-marker-alt text-success me-1"></i>Lokal</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Judul Kegiatan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('judul_kegiatan') is-invalid @enderror" 
                              name="judul_kegiatan" rows="3" required>{{ old('judul_kegiatan') }}</textarea>
                    @error('judul_kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Manfaat Kerjasama</label>
                    <textarea class="form-control @error('manfaat') is-invalid @enderror" 
                              name="manfaat" rows="3">{{ old('manfaat') }}</textarea>
                    @error('manfaat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Bukti Kerjasama (MOU/PDF/DOC)</label>
                    <input type="file" class="form-control @error('bukti_kerjasama') is-invalid @enderror" 
                           name="bukti_kerjasama" accept=".pdf,.doc,.docx">
                    <div class="form-text">Format: PDF, DOC, DOCX. Maksimal 5MB.</div>
                    @error('bukti_kerjasama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-3 justify-content-end mt-4 pt-3 border-top">
                    <a href="{{ route('kerjasama.index') }}" class="btn btn-secondary btn-lg px-5">Batal</a>
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection