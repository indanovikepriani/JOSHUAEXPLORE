<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya - JOSHUA EXPLORE</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #0b2e22;
            --primary: #157351;
            --accent: #f28c5e;
            --text-light: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-light); overflow-x: hidden; position: relative; }
        
        .bg-glow { position: absolute; border-radius: 50%; filter: blur(100px); z-index: -1; }
        .glow-1 { top: -10%; left: -10%; width: 500px; height: 500px; background: rgba(21, 115, 81, 0.6); }
        .glow-2 { bottom: -10%; right: -5%; width: 450px; height: 450px; background: rgba(242, 140, 94, 0.2); }

        .glass { background: var(--glass-bg); backdrop-filter: blur(12px); border: 1px solid var(--glass-border); border-radius: 20px; }

        header { display: flex; justify-content: space-between; align-items: center; padding: 2rem 5%; }
        .logo { font-size: 1.5rem; font-weight: 700; color: white; text-decoration: none; }
        nav a { color: var(--text-light); text-decoration: none; margin: 0 1.2rem; transition: 0.3s; }
        nav a:hover { color: var(--accent); }

        .account-wrapper { max-width: 700px; margin: 2rem auto 5rem; padding: 0 5%; }
        .form-title { font-size: 1.8rem; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        
        .modal-input { width: 100%; padding: 14px; margin: 10px 0 20px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 12px; color: white; outline: none; transition: 0.3s; }
        .modal-input:focus { border-color: var(--primary); background: rgba(255, 255, 255, 0.1); }
        
        .btn-submit { width: 100%; background: var(--primary); color: white; border: none; padding: 14px; border-radius: 12px; cursor: pointer; font-weight: 600; font-size: 1rem; transition: 0.3s; }
        .btn-submit:hover { background: #10593e; transform: translateY(-2px); }

        .alert-glass { position: fixed; top: 20px; right: 20px; background: rgba(21, 115, 81, 0.8); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3); color: white; padding: 15px 25px; border-radius: 10px; z-index: 9999; box-shadow: 0 10px 30px rgba(0,0,0,0.3); animation: slideIn 0.5s ease-out forwards; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    
    </style>
</head>
<body>
    <div class="bg-glow glow-1"></div>
    <div class="bg-glow glow-2"></div>

    @if(session('success'))
        <div class="alert-glass"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    <header style="display: flex; justify-content: space-between; align-items: center; padding: 2rem 5%;">
        <a href="{{ route('home') }}" class="logo" style="font-size: 1.5rem; font-weight: 700; color: white; text-decoration: none;">
            <i class="fas fa-mountain"></i> JOSHUA EXPLORE
        </a>
        
        <nav style="display: flex; align-items: center;">
            <a href="{{ route('home') }}" style="color: var(--text-light); text-decoration: none; margin: 0 1.2rem; transition: 0.3s; font-size: 0.95rem;">Beranda</a>
            
            <a href="{{ route('adventure') }}" style="color: var(--text-light); text-decoration: none; margin: 0 1.2rem; transition: 0.3s; font-size: 0.95rem;">Adventure</a>
            
            <a href="{{ route('review.page') }}" style="color: var(--text-light); text-decoration: none; margin: 0 1.2rem; transition: 0.3s; font-size: 0.95rem;">Review</a>
            
            <a href="{{ route('about') }}" style="color: var(--text-light); text-decoration: none; margin: 0 1.2rem; transition: 0.3s; font-size: 0.95rem;">About Us</a>
            
            <a href="{{ route('contact') }}" style="color: var(--text-light); text-decoration: none; margin: 0 1.2rem; transition: 0.3s; font-size: 0.95rem;">Contact</a>
            
            @auth
                <a href="{{ route('account') }}" style="color: var(--accent); text-decoration: none; margin: 0 1.2rem; font-weight: 600; font-size: 0.95rem;">
                    <i class="fas fa-user-circle"></i> Akun
                </a>
                
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" style="background: rgba(231, 76, 60, 0.2); color: #ff7675; border: 1px solid rgba(231, 76, 60, 0.5); padding: 8px 20px; border-radius: 20px; cursor: pointer; font-family: 'Poppins', sans-serif; font-size: 0.9rem; font-weight: 600; margin-left: 1rem; transition: 0.3s;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" style="background: var(--glass-bg); border: 1px solid var(--glass-border); color: white; padding: 10px 24px; border-radius: 30px; text-decoration: none; margin-left: 1rem; font-weight: 600; font-size: 0.95rem; transition: 0.3s;">
                    <i class="fas fa-sign-in-alt"></i> Login / Register
                </a>
            @endauth
        </nav>
    </header>

    <div class="account-wrapper">
        <div class="glass" style="padding: 3rem;">
            <h2 class="form-title"><i class="fas fa-id-card" style="color: var(--accent);"></i> Identitas Akun Pengguna</h2>
            <p style="opacity: 0.7; font-size: 0.9rem; margin-bottom: 25px;">Lengkapi detail identitas Anda agar valid saat diserahkan ke tour guide resmi wisata pendakian.</p>
            
            <form action="{{ route('account.update') }}" method="POST">
                @csrf
                @method('PUT')

                <label style="font-size: 0.9rem; opacity: 0.8;">Nama Lengkap:</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="modal-input">

                <label style="font-size: 0.9rem; opacity: 0.8;">Alamat Email (Tidak dapat diubah):</label>
                <input type="email" value="{{ $user->email }}" disabled class="modal-input" style="opacity: 0.5; cursor: not-allowed;">

                <label style="font-size: 0.9rem; opacity: 0.8;">Umur Anda (Tahun):</label>
                <input type="number" name="age" value="{{ old('age', $user->age) }}" placeholder="Contoh: 21" class="modal-input">

                <label style="font-size: 0.9rem; opacity: 0.8;">Nomor WhatsApp Pasif / Aktif:</label>
                <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" placeholder="Contoh: 08123456789" class="modal-input">

                <button type="submit" class="btn-submit">Simpan Perubahan Profil</button>
            </form>
        </div>
    </div>
    
</body>
</html>
