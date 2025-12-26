<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD UNTAG</title>
    
    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Font Awesome (Untuk Ikon) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    {{-- CSS CUSTOM & DARK MODE --}}
    <style>
        /* Transisi halus saat ganti tema */
        body, .sidebar, .content, .card, .table, .nav-link {
            transition: all 0.3s ease;
        }

        /* Layout Dasar */
        .sidebar { min-height: 100vh; width: 250px; position: fixed; top: 0; left: 0; bottom: 0; z-index: 100; }
        .content { margin-left: 250px; padding: 20px; }

        /* === DARK MODE STYLES === */
        body.dark-mode {
            background-color: #121212;
            color: #e0e0e0;
        }

        /* Override warna Sidebar saat Dark Mode */
        body.dark-mode .sidebar {
            background-color: #1a1a1a !important; /* Timpa bg-primary */
            border-right: 1px solid #333;
        }

        /* Tabel di Dark Mode */
        body.dark-mode .table {
            color: #e0e0e0;
            border-color: #333;
        }
        body.dark-mode .table thead th {
            background-color: #2c2c2c;
            color: white;
            border-color: #444;
        }
        body.dark-mode .table td {
            border-color: #444;
        }

        /* Card di Dark Mode */
        body.dark-mode .card {
            background-color: #1e1e1e;
            border-color: #333;
            color: #e0e0e0;
        }
        body.dark-mode .card-header {
            background-color: #2c2c2c;
            border-bottom: 1px solid #333;
        }

        /* Form Input di Dark Mode */
        body.dark-mode .form-control, 
        body.dark-mode .form-select {
            background-color: #2c2c2c;
            border-color: #444;
            color: white;
        }
        body.dark-mode .form-control::placeholder { color: #aaa; }
    </style>
</head>
<body> 
    
    {{-- SIDEBAR --}}
    <div class="sidebar bg-primary text-white p-3 d-flex flex-column">
        <h4>SIAKAD</h4>
        <p class="small mb-4">Login sebagai: <strong>{{ Auth::user()->name ?? 'User' }}</strong></p>
        
        <hr>
        
        <ul class="nav flex-column mb-auto">
            
            {{-- MENU UNTUK ADMIN --}}
            @if(Auth::user()->role == 'admin')
                <li class="nav-item mb-2">
                    <a href="{{ url('/admin/dashboard') }}" class="nav-link text-white"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ url('/admin/dosen') }}" class="nav-link text-white"><i class="fas fa-chalkboard-teacher me-2"></i> Data Dosen</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ url('/admin/mk') }}" class="nav-link text-white"><i class="fas fa-book me-2"></i> Data Mata Kuliah</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ url('/admin/mahasiswa') }}" class="nav-link text-white"><i class="fas fa-user-graduate me-2"></i> Data Mahasiswa</a>
                </li>
            
            {{-- MENU UNTUK MAHASISWA --}}
            @else
                <li class="nav-item mb-2">
                    <a href="{{ url('/mahasiswa/dashboard') }}" class="nav-link text-white"><i class="fas fa-home me-2"></i> Dashboard</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ url('/mahasiswa/profil') }}" class="nav-link text-white"><i class="fas fa-user me-2"></i> Data Mahasiswa</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ url('/mahasiswa/krs') }}" class="nav-link text-white"><i class="fas fa-file-alt me-2"></i> SKS Diambil</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ url('/mahasiswa/kemajuan') }}" class="nav-link text-white"><i class="fas fa-chart-line me-2"></i> Laporan Kemajuan</a>
                </li>
            @endif

        </ul>

        {{-- BAGIAN BAWAH SIDEBAR --}}
        <div class="mt-auto">
            <hr>
            
            {{-- TOMBOL GANTI TEMA --}}
            <button onclick="toggleTheme()" class="btn btn-outline-light w-100 mb-2 d-flex align-items-center justify-content-center">
                <i class="fas fa-moon me-2 theme-icon"></i> 
                <span id="theme-text">Mode Gelap</span>
            </button>

            {{-- TOMBOL LOGOUT --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger w-100">
                    <i class="fas fa-sign-out-alt me-2"></i> LOGOUT
                </button>
            </form>
        </div>
    </div>

    {{-- KONTEN UTAMA --}}
    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- SCRIPT LOGIC DARK MODE --}}
    <script>
        // 1. Cek LocalStorage saat halaman dimuat
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
            document.body.classList.add('dark-mode');
            updateIcon(true);
        }

        // 2. Fungsi Toggle
        function toggleTheme() {
            const body = document.body;
            body.classList.toggle('dark-mode');
            const isDark = body.classList.contains('dark-mode');

            // Simpan ke LocalStorage
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            
            // Update Ikon & Text
            updateIcon(isDark);
        }

        // 3. Fungsi Update Tampilan Tombol
        function updateIcon(isDark) {
            const icon = document.querySelector('.theme-icon');
            const text = document.getElementById('theme-text');
            
            if(isDark) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
                text.innerText = "Mode Terang";
            } else {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
                text.innerText = "Mode Gelap";
            }
        }
    </script>
</body>
</html>