<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - ExplorePeak</title>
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-light);
            overflow: hidden;
            position: relative;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Background Glow */
        .bg-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            z-index: -1;
        }
        .glow-1 { top: -20%; left: -10%; width: 600px; height: 600px; background: rgba(21, 115, 81, 0.7); }
        .glow-2 { bottom: -20%; right: -10%; width: 500px; height: 500px; background: rgba(242, 140, 94, 0.4); }

        /* Animasi Transisi Masuk */
        @keyframes pageIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 30px 60px rgba(0,0,0,0.4);
            animation: pageIn 0.8s ease-out; /* Jalankan animasi */
        }

        .logo-area {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .logo-area i {
            color: var(--primary);
            font-size: 1.8rem;
        }

        .auth-card h2 { font-size: 1.8rem; margin-bottom: 8px; font-weight: 600; }
        .auth-card p.subtitle { font-size: 0.9rem; opacity: 0.7; margin-bottom: 25px; }

        .input-group { position: relative; margin-bottom: 15px; text-align: left; }
        .input-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent);
            opacity: 0.8;
        }

        .input-group input {
            width: 100%;
            padding: 14px 20px 14px 50px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            color: white;
            font-size: 0.95rem;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.12);
        }

        .btn-action {
            display: block;
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-action:hover {
            background: #10593e;
            transform: translateY(-2px);
        }

        .auth-footer { margin-top: 20px; font-size: 0.9rem; }
        .auth-footer a { color: var(--text-light); font-weight: 600; transition: 0.3s; }
        .auth-footer a:hover { color: var(--accent); }

        .alert-error {
            background: rgba(231, 76, 60, 0.2);
            border: 1px solid rgba(231, 76, 60, 0.5);
            color: #ff7675;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 0.85rem;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="bg-glow glow-1"></div>
    <div class="bg-glow glow-2"></div>

    <div class="auth-card">
        <div class="logo-area">
            <i class="fas fa-mountain"></i> ExplorePeak
        </div>
        
        <h2>Daftar Akun</h2>
        <p class="subtitle">Buat akun untuk mulai mendaki bersama kami.</p>

        @if($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <i class="fas fa-exclamation-circle"></i> {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="name" placeholder="Nama Lengkap" required value="{{ old('name') }}">
            </div>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Alamat Email" required value="{{ old('email') }}">
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password (Min. 6 Karakter)" required>
            </div>

            <div class="input-group">
                <i class="fas fa-check-double"></i>
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
            </div>

            <button type="submit" class="btn-action">Daftar Sekarang</button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</body>
</html>