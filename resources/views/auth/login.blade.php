<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- [BARU] Tambahkan Font Awesome untuk Ikon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body { background-color: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; position: relative; transition: background-color 0.3s; }
        .login-card { width: 400px; padding: 30px; border-radius: 10px; background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: background-color 0.3s, color 0.3s; }

        /* [BARU] CSS KHUSUS DARK MODE */
        body.dark-mode {
            background-color: #121212 !important;
            color: #e0e0e0;
        }
        body.dark-mode .login-card {
            background-color: #1e1e1e !important;
            color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.5);
            border: 1px solid #333;
        }
        body.dark-mode .form-control {
            background-color: #2c2c2c;
            border-color: #444;
            color: white;
        }
        body.dark-mode .form-control::placeholder { color: #aaa; }
        
        /* [BARU] POSISI TOMBOL TOGGLE (POJOK KANAN ATAS) */
        .theme-toggle-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 1px solid #ddd;
            background: white;
            color: #333;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        body.dark-mode .theme-toggle-btn {
            background-color: #333;
            border-color: #555;
            color: white;
        }
    </style>
</head>
<body>

    {{-- [BARU] TOMBOL GANTI TEMA --}}
    <button onclick="toggleTheme()" class="theme-toggle-btn btn">
        <i class="fas fa-moon theme-icon"></i>
    </button>

    <div class="login-card">
        <h3 class="text-center mb-4">SIAKAD LOGIN</h3>
        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Username / NBI</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan NBI atau admin" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">MASUK</button>
        </form>
    </div>

    {{-- [BARU] SCRIPT LOGIC DARK MODE --}}
    <script>
        // 1. Cek LocalStorage saat halaman dimuat (agar tema tersimpan)
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-mode');
            document.querySelector('.theme-icon').classList.replace('fa-moon', 'fa-sun');
        }

        // 2. Fungsi Tombol
        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            
            // Simpan status ke browser
            localStorage.setItem('theme', isDark ? 'dark' : 'light');

            // Ganti Ikon
            const icon = document.querySelector('.theme-icon');
            if (isDark) {
                icon.classList.replace('fa-moon', 'fa-sun');
            } else {
                icon.classList.replace('fa-sun', 'fa-moon');
            }
        }
    </script>
</body>
</html>