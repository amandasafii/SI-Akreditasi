@extends('layouts.app')

@section('title', 'Edit Kerjasama - Sistem Akreditasi')

@section('content')
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0"><i class="fas fa-edit me-3"></i>Edit Data Kerjasama</h2>
                <p class="mb-0 opacity-75">{{ $kerjasama->lembaga_mitra }}</p>
            </div>
            <a href="{{ route('kerjasama.index') }}" class="btn btn-light btn-lg">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('kerjasama.update', $kerjasama->id_kerjasama) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Lembaga Mitra <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('lembaga_mitra') is-invalid @enderror" 
                               name="lembaga_mitra" value="{{ old('lembaga_mitra', $kerjasama->lembaga_mitra) }}" required>
                        @error('lembaga_mitra')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Waktu/Durasi</label>
                        <input type="text" class="form-control @error('waktu_durasi') is-invalid @enderror" 
                               name="waktu_durasi" value="{{ old('waktu_durasi', $kerjasama->waktu_durasi) }}">
                        @error('waktu_durasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold d-block">Tingkat Kerjasama</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tingkat_internasional" value="1" 
                               {{ old('tingkat_internasional', $kerjasama->tingkat_internasional) ? 'checked' : '' }}>
                        <label class="form-check-label"><i class="fas fa-globe text-danger me-1"></i>Internasional</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tingkat_nasional" value="1" 
                               {{ old('tingkat_nasional', $kerjasama->tingkat_nasional) ? 'checked' : '' }}>
                        <label class="form-check-label"><i class="fas fa-flag text-primary me-1"></i>Nasional</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tingkat_lokal" value="1" 
                               {{ old('tingkat_lokal', $kerjasama->tingkat_lokal) ? 'checked' : '' }}>
                        <label class="form-check-label"><i class="fas fa-map-marker-alt text-success me-1"></i>Lokal</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Judul Kegiatan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('judul_kegiatan') is-invalid @enderror" 
                              name="judul_kegiatan" rows="3" required>{{ old('judul_kegiatan', $kerjasama->judul_kegiatan) }}</textarea>
                    @error('judul_kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Manfaat Kerjasama</label>
                    <textarea class="form-control @error('manfaat') is-invalid @enderror" 
                              name="manfaat" rows="3">{{ old('manfaat', $kerjasama->manfaat) }}</textarea>
                    @error('manfaat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Bukti Kerjasama</label>
                    
                    @if($kerjasama->bukti_kerjasama)
                    <div class="alert alert-info d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <i class="fas fa-file-alt me-2"></i>
                            <strong>File saat ini:</strong> {{ basename($kerjasama->bukti_kerjasama) }}
                        </div>
                        <a href="{{ route('kerjasama.download', $kerjasama->id_kerjasama) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-download me-1"></i>Download
                        </a>
                    </div>
                    @endif

                    <input type="file" class="form-control @error('bukti_kerjasama') is-invalid @enderror" 
                           name="bukti_kerjasama" accept=".pdf,.doc,.docx">
                    <div class="form-text">Kosongkan jika tidak ingin mengubah file. Format: PDF, DOC, DOCX. Max 5MB.</div>
                    @error('bukti_kerjasama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-3 justify-content-end mt-4 pt-3 border-top">
                    <a href="{{ route('kerjasama.index') }}" class="btn btn-secondary btn-lg px-5">Batal</a>
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-save me-2"></i>Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection