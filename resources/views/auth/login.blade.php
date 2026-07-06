<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ExplorePeak</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* Tambahkan ini di dalam <style> halaman Login */
@keyframes pageIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.auth-card {
    /* ... kode yang sudah ada ... */
    animation: pageIn 0.8s ease-out; /* Tambahkan baris ini */
}
        :root {
            --bg-color: #0b2e22;
            --primary: #157351;
            --accent: #f28c5e;
            --text-light: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-light);
            overflow: hidden; /* Mencegah scroll pada halaman login */
            position: relative;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Efek Cahaya Latar Belakang (Glow) */
        .bg-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            z-index: -1;
        }
        .glow-1 { top: -20%; left: -10%; width: 600px; height: 600px; background: rgba(21, 115, 81, 0.7); }
        .glow-2 { bottom: -20%; right: -10%; width: 500px; height: 500px; background: rgba(242, 140, 94, 0.4); }

        /* Kartu Login Glassmorphism */
        .auth-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 50px 40px;
            width: 100%;
            max-width: 450px;
            text-align: center;
            box-shadow: 0 30px 60px rgba(0,0,0,0.4);
            position: relative;
        }

        /* Ornamen Bintang Kecil (Opsional untuk estetika) */
        .star { position: absolute; color: rgba(255,255,255,0.3); font-size: 12px; }
        .star-1 { top: 20px; left: 20px; }
        .star-2 { top: 30px; right: 30px; font-size: 16px; }
        .star-3 { bottom: 20px; right: 20px; }
        .star-4 { bottom: 30px; left: 30px; font-size: 14px; }

        .logo-area {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .logo-area i {
            color: var(--primary);
            background: linear-gradient(135deg, #157351, #7be0b5);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2rem;
        }

        .auth-card h2 {
            font-size: 2rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .auth-card p.subtitle {
            font-size: 0.95rem;
            opacity: 0.7;
            margin-bottom: 35px;
        }

        /* Input Group dengan Ikon */
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent);
            opacity: 0.8;
        }

        .input-group input {
            width: 100%;
            padding: 16px 20px 16px 50px; /* Padding kiri lebih besar untuk ikon */
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 0 15px rgba(21, 115, 81, 0.3);
        }

        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        /* Tombol Action */
        .btn-action {
            display: block;
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-action:hover {
            background: #10593e;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .auth-footer {
            margin-top: 25px;
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .auth-footer a {
            color: var(--text-light);
            text-decoration: underline;
            font-weight: 600;
            transition: color 0.3s;
        }

        .auth-footer a:hover {
            color: var(--accent);
        }

        /* Alert Box (Jika ada error login) */
        .alert-error {
            background: rgba(231, 76, 60, 0.2);
            border: 1px solid rgba(231, 76, 60, 0.5);
            color: #ff7675;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="bg-glow glow-1"></div>
    <div class="bg-glow glow-2"></div>

    <div class="auth-card">
        <i class="fas fa-star star star-1"></i>
        <i class="fas fa-star star star-2"></i>
        <i class="fas fa-star star star-3"></i>
        <i class="fas fa-star star star-4"></i>

        <div class="logo-area">
            <i class="fas fa-leaf"></i> ExplorePeak
        </div>
        
        <h2>Masuk ke Akun</h2>
        <p class="subtitle">Petualangan Anda menanti.</p>

        @if($errors->any())
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i> Email atau password yang Anda masukkan salah.
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Alamat Email" required value="{{ old('email') }}">
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" class="btn-action">Masuk</button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>
</body>
</html>