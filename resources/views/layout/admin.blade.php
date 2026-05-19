<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPOLAR-IMIGRASI</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-bg: #1e293b; /* Navy Dark */
            --sidebar-hover: rgba(255, 255, 255, 0.08);
            --primary-blue: #3b82f6;
            --sidebar-width: 260px; /* Lebar Sidebar Standar */
            --sidebar-collapsed-width: 80px; /* Lebar Sidebar Ciut */
        }

        body { 
            font-family: 'Inter', 'Segoe UI', Roboto, sans-serif; 
            background-color: #f1f5f9; 
            color: #334155;
            overflow-x: hidden;
        }

        /* --- SIDEBAR STYLING (ANIMASI CIUT-MEKAR) --- */
        .sidebar { 
            width: var(--sidebar-width);
            height: 100vh; 
            background: var(--sidebar-bg); 
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            overflow-y: auto; 
            transition: all 0.3s ease-in-out; /* Animasi mulus */
        }

        /* Class ketika sidebar diciutkan */
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        /* Sembunyikan elemen teks saat ciut */
        .sidebar.collapsed .hide-on-collapse {
            display: none !important;
        }

        /* Tampilkan elemen mini saat ciut (Logo mini / Logout bulat) */
        .show-on-collapse {
            display: none !important;
        }
        .sidebar.collapsed .show-on-collapse {
            display: block !important;
            text-align: center;
        }

        .navbar-brand { 
            font-weight: 800; 
            letter-spacing: 1px; 
            color: white !important;
            font-size: 1.1rem;
            white-space: normal; /* Agar tulisan panjang bisa turun ke bawah */
            line-height: 1.3;
        }

        .nav-link { 
            color: #94a3b8 !important; 
            margin-bottom: 8px;
            padding: 12px 15px;
            transition: all 0.3s;
            border-radius: 8px;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }

        .nav-link i { 
            font-size: 1.2rem; 
            transition: margin 0.3s;
        }

        /* Pusatkan icon saat sidebar ciut */
        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 12px 0;
        }
        .sidebar.collapsed .nav-link i {
            margin-right: 0 !important;
            font-size: 1.4rem;
        }

        .nav-link:hover {
            background-color: var(--sidebar-hover);
            color: #fff !important;
        }

        .nav-link.active {
            background-color: var(--primary-blue) !important;
            color: #fff !important;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        /* --- CONTENT AREA STYLING --- */
        .main-content { 
            margin-left: var(--sidebar-width); 
            width: calc(100% - var(--sidebar-width));
            padding: 30px; 
            transition: all 0.3s ease-in-out;
        }

        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
            width: calc(100% - var(--sidebar-collapsed-width));
        }

        /* Tombol Toggle Sidebar */
        #sidebarToggle {
            background: white;
            border: 1px solid #e2e8f0;
            color: #334155;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            transition: all 0.2s;
        }
        #sidebarToggle:hover {
            background: #f8fafc;
            color: var(--primary-blue);
        }

        .header-title {
            font-weight: 700;
            color: #1e293b;
        }

        /* Generic Card Styling */
        .card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04); 
            transition: transform 0.2s;
        }

        .alert {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        /* Scrollbar Sidebar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show-mobile { transform: translateX(0); }
            .main-content { margin-left: 0 !important; width: 100% !important; }
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    
    <nav class="sidebar p-3 d-flex flex-column d-none d-md-flex" id="sidebar">
        
        <div class="text-center py-3">
            <div class="hide-on-collapse">
                <h4 class="navbar-brand mb-1">SIPOLAR</h4>
                <h5 class="navbar-brand mb-0 text-wrap" style="font-size: 0.9rem;">SISTEM PENGELOLAAN ARSIP</h5>
                <small class="text-info mt-2 d-block" style="font-size: 0.7rem; opacity: 0.8;">OFFICIAL APP</small>
            </div>
            <div class="show-on-collapse">
                <i class="bi bi-box-seam-fill text-primary" style="font-size: 2rem;"></i>
            </div>
        </div>
        
        <hr class="text-secondary my-3">
        
        <ul class="nav flex-column mb-auto">
            <li class="nav-item" title="Dashboard">
                <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">
                    <i class="bi bi-grid-fill me-3"></i> <span class="hide-on-collapse">Dashboard</span>
                </a>
            </li>
            
            <li class="nav-item" title="Data Arsip">
                <a class="nav-link {{ Request::is('arsip*') ? 'active' : '' }}" href="{{ route('arsip.index') }}">
                    <i class="bi bi-file-earmark-text-fill me-3"></i> <span class="hide-on-collapse">Data Arsip</span>
                </a>
            </li>
            
            @if(auth()->check() && auth()->user()->role == 'admin')
                <li class="nav-item" title="Rak Arsip">
                    <a class="nav-link {{ Request::is('rak*') ? 'active' : '' }}" href="{{ route('rak.index') }}">
                        <i class="bi bi-archive-fill me-3"></i> <span class="hide-on-collapse">Rak Arsip</span>
                    </a>
                </li>
                <li class="nav-item" title="Data Pegawai">
                    <a class="nav-link {{ Request::is('pegawai*') ? 'active' : '' }}" href="{{ route('pegawai.index') }}">
                        <i class="bi bi-person-badge-fill me-3"></i> <span class="hide-on-collapse">Data Pegawai</span>
                    </a>
                </li>
                <li class="nav-item" title="Jenis Arsip">
                    <a class="nav-link {{ Request::is('jenis-arsip*') ? 'active' : '' }}" href="{{ route('jenis-arsip.index') }}">
                        <i class="bi bi-tags-fill me-3"></i> <span class="hide-on-collapse">Jenis Arsip</span>
                    </a>
                </li>
            @endif
            
            <li class="nav-item" title="Pinjam / Kembali">
                <a class="nav-link {{ Request::is('peminjaman*') ? 'active' : '' }}" href="{{ route('peminjaman.index') }}">
                    <i class="bi bi-arrow-left-right me-3"></i> <span class="hide-on-collapse">Pinjam/Kembali</span>
                </a>
            </li>
        </ul>

        <div class="mt-auto pt-4">
            
            <div class="p-3 bg-dark rounded-4 text-center shadow-sm hide-on-collapse" style="background: rgba(0,0,0,0.2) !important;">
                <small class="text-secondary d-block">User logged in:</small>
                <small class="fw-bold text-white">{{ auth()->check() ? auth()->user()->name : 'Guest' }}</small>
                <span class="badge bg-primary mt-1 d-block">{{ auth()->check() ? strtoupper(auth()->user()->role) : '-' }}</span>
                
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger w-100 fw-bold">
                        <i class="bi bi-box-arrow-left me-1"></i> Logout
                    </button>
                </form>
            </div>

            <div class="show-on-collapse">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger rounded-circle p-2 shadow" title="Logout ({{ auth()->check() ? auth()->user()->name : 'Guest' }})">
                        <i class="bi bi-power m-0 fs-5"></i>
                    </button>
                </form>
            </div>

        </div>
    </nav>

    <main class="main-content" id="mainContent">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-3">
                
                <button class="btn rounded-3" id="sidebarToggle" title="Kecilkan/Besarkan Menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                
                <div>
                    @if(!Request::is('/'))
                        <h2 class="header-title mb-0">Pengolahan Arsip</h2>
                        <p class="text-muted small mb-0">Selamat datang di panel kendali berkas.</p>
                    @endif
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-3 fs-4 text-success"></i>
                    <div>
                        <strong>Berhasil!</strong> {{ session('success') }}
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');

        toggleBtn.addEventListener('click', function() {
            // Tambah/Hapus class collapsed pada sidebar
            sidebar.classList.toggle('collapsed');
            // Tambah/Hapus class expanded pada main content biar ikut melebar
            mainContent.classList.toggle('expanded');
        });
    });
</script>

</body>
</html>