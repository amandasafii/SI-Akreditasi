@extends('layouts.app')

@section('title', 'Data Kerjasama - Sistem Akreditasi')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0"><i class="fas fa-handshake me-3"></i>Data Kerjasama</h2>
            <p class="mb-0 opacity-75">Kelola data kerjasama institusi dengan mitra</p>
        </div>
        <a href="{{ route('kerjasama.create') }}" class="btn btn-light btn-lg">
            <i class="fas fa-plus me-2"></i>Tambah Kerjasama
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-gradient-danger text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Internasional</h6>
                        <h3 class="mb-0">{{ $kerjasama->where('tingkat_internasional', 1)->count() }}</h3>
                    </div>
                    <i class="fas fa-globe fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Nasional</h6>
                        <h3 class="mb-0">{{ $kerjasama->where('tingkat_nasional', 1)->count() }}</h3>
                    </div>
                    <i class="fas fa-flag fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-gradient-success text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Lokal</h6>
                        <h3 class="mb-0">{{ $kerjasama->where('tingkat_lokal', 1)->count() }}</h3>
                    </div>
                    <i class="fas fa-map-marker-alt fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-gradient-info text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Total</h6>
                        <h3 class="mb-0">{{ $kerjasama->total() }}</h3>
                    </div>
                    <i class="fas fa-handshake fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Export -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <form action="{{ route('kerjasama.index') }}" method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control" placeholder="Cari lembaga mitra..." value="{{ request('search') }}">
                        <select name="tingkat" class="form-select" style="width: 150px;">
                            <option value="">Semua Tingkat</option>
                            <option value="internasional" {{ request('tingkat') == 'internasional' ? 'selected' : '' }}>Internasional</option>
                            <option value="nasional" {{ request('tingkat') == 'nasional' ? 'selected' : '' }}>Nasional</option>
                            <option value="lokal" {{ request('tingkat') == 'lokal' ? 'selected' : '' }}>Lokal</option>
                        </select>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('kerjasama.export.word') }}" class="btn btn-info me-2">
                        <i class="fas fa-file-word me-2"></i>Export Word
                    </a>
                    <a href="{{ route('kerjasama.export.excel') }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="kerjasamaTable">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Lembaga Mitra</th>
                            <th width="10%">Tingkat</th>
                            <th width="25%">Judul Kegiatan</th>
                            <th width="15%">Manfaat</th>
                            <th width="10%">Durasi</th>
                            <th width="8%">Bukti</th>
                            <th width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kerjasama as $index => $item)
                        <tr>
                            <td>{{ $kerjasama->firstItem() + $index }}</td>
                            <td>
                                <strong>{{ $item->lembaga_mitra }}</strong>
                                <br>
                                <small class="text-muted">{{ $item->created_at->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                @if($item->tingkat_internasional)
                                    <span class="badge bg-danger"><i class="fas fa-globe me-1"></i>Internasional</span>
                                @endif
                                @if($item->tingkat_nasional)
                                    <span class="badge bg-primary"><i class="fas fa-flag me-1"></i>Nasional</span>
                                @endif
                                @if($item->tingkat_lokal)
                                    <span class="badge bg-success"><i class="fas fa-map-marker-alt me-1"></i>Lokal</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($item->judul_kegiatan, 80) }}</td>
                            <td>{{ Str::limit($item->manfaat, 50) ?: '-' }}</td>
                            <td>{{ $item->waktu_durasi ?: '-' }}</td>
                            <td class="text-center">
                                @if($item->bukti_kerjasama)
                                    <a href="{{ route('kerjasama.download', $item->id_kerjasama) }}" class="btn btn-sm btn-outline-primary" title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                @else
                                    <span class="badge bg-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('kerjasama.edit', $item->id_kerjasama) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit text-white"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete" 
                                        data-id="{{ $item->id_kerjasama }}" 
                                        data-nama="{{ $item->lembaga_mitra }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                <form id="delete-form-{{ $item->id_kerjasama }}" 
                                      action="{{ route('kerjasama.destroy', $item->id_kerjasama) }}" 
                                      method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data kerjasama</p>
                                <a href="{{ route('kerjasama.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Tambah Data
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Menampilkan {{ $kerjasama->firstItem() ?? 0 }} - {{ $kerjasama->lastItem() ?? 0 }} dari {{ $kerjasama->total() }} data
                </div>
                {{ $kerjasama->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.btn-delete').click(function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data kerjasama dengan " + nama + " akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    });
});
</script>
@endpush

@push('styles')
<style>
.bg-gradient-danger { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
.bg-gradient-primary { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.bg-gradient-success { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
.bg-gradient-info { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.page-header { background: linear-gradient(135deg, #1a5f7a 0%, #159895 100%); color: white; padding: 30px; border-radius: 15px; }
</style>
@endpush