<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Akreditasi')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #1a5f7a; color: white; }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 12px 20px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { 
            background: rgba(255,255,255,0.1); 
            color: white; 
        }
        .main-content { padding: 20px; }
        .card { border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-primary { background: #1a5f7a; border-color: #1a5f7a; }
        .btn-primary:hover { background: #134b61; border-color: #134b61; }
        .page-header { background: linear-gradient(135deg, #1a5f7a 0%, #159895 100%); 
                      color: white; padding: 25px; border-radius: 10px; margin-bottom: 25px; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-3">
                    <h4 class="text-center mb-4"><i class="fas fa-university"></i></h4>
                    <nav class="nav flex-column">
                        <a class="nav-link" href="#"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                        <a class="nav-link" href="#"><i class="fas fa-layer-group me-2"></i>Kategori</a>
                        <a class="nav-link" href="#"><i class="fas fa-star me-2"></i>Budaya Mutu</a>
                        <a class="nav-link" href="#"><i class="fas fa-graduation-cap me-2"></i>Pendidikan</a>
                        <a class="nav-link" href="#"><i class="fas fa-flask me-2"></i>Penelitian</a>
                        <a class="nav-link" href="#"><i class="fas fa-hands-helping me-2"></i>Pengabdian</a>
                        <a class="nav-link" href="#"><i class="fas fa-balance-scale me-2"></i>Akuntabilitas</a>
                        <a class="nav-link" href="#"><i class="fas fa-money-bill-wave me-2"></i>KIP</a>
                        <a class="nav-link" href="#"><i class="fas fa-chalkboard-teacher me-2"></i>Dosen</a>
                        <a class="nav-link" href="#"><i class="fas fa-tasks me-2"></i>EWMP BKD</a>
                        <a class="nav-link" href="#"><i class="fas fa-user-graduate me-2"></i>Dosen Doktor</a>
                        <a class="nav-link" href="#"><i class="fas fa-users-cog me-2"></i>Tenaga Pendidik</a>
                        <a class="nav-link" href="#"><i class="fas fa-building me-2"></i>DUDI</a>
                        <a class="nav-link" href="#"><i class="fas fa-book me-2"></i>Buku Ajar</a>
                        <a class="nav-link" href="#"><i class="fas fa-chart-bar me-2"></i>Jumlah Mhs</a>
                        <a class="nav-link" href="#"><i class="fas fa-file-alt me-2"></i>Publikasi</a>
                        <a class="nav-link" href="#"><i class="fas fa-hand-holding-usd me-2"></i>Hibah</a>
                        <a class="nav-link" href="#"><i class="fas fa-certificate me-2"></i>HKI</a>
                        <a class="nav-link" href="#"><i class="fas fa-list-alt me-2"></i>Judul Dosen</a>
                        <a class="nav-link" href="#"><i class="fas fa-folder-open me-2"></i>Dokumen</a>
                        <a class="nav-link active" href="{{ route('kerjasama.index') }}">
                            <i class="fas fa-handshake me-2"></i>Kerjasama
                        </a>
                        <a class="nav-link" href="#"><i class="fas fa-user-slash me-2"></i>Dropout</a>
                        <a class="nav-link" href="#"><i class="fas fa-trophy me-2"></i>Prestasi</a>
                        <a class="nav-link" href="#"><i class="fas fa-graduation-cap me-2"></i>Kelulusan</a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>
</html>