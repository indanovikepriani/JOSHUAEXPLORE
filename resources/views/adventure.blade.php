<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petualangan Destinasi - JOSHUA EXPLORE</title>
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
        .glow-2 { top: 40%; right: -5%; width: 400px; height: 400px; background: rgba(242, 140, 94, 0.3); }

        .glass { background: var(--glass-bg); backdrop-filter: blur(12px); border: 1px solid var(--glass-border); border-radius: 20px; }

        /* Header Navigasi */
        header { display: flex; justify-content: space-between; align-items: center; padding: 2rem 5%; }
        .logo { font-size: 1.5rem; font-weight: 700; color: white; text-decoration: none; }
        nav a { color: var(--text-light); text-decoration: none; margin: 0 1.2rem; transition: 0.3s; }
        nav a:hover { color: var(--accent); }
        .btn-contact { background: var(--glass-bg); border: 1px solid var(--glass-border); color: white; padding: 10px 24px; border-radius: 30px; cursor: pointer; text-decoration: none; transition: 0.3s; }
        .btn-contact:hover { background: white; color: var(--bg-color); }

        /* Grid Katalog */
        .destinations { padding: 2rem 5% 5rem; }
 /* 1. Ubah auto-fit menjadi auto-fill */
.card-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
    gap: 2rem; 
    justify-content: center; /* Tambahan agar posisi kartu ke tengah jika datanya sedikit */
}

/* 2. Tambahkan batas maksimal lebar kartu (max-width) */
.glass-card { 
    background: var(--glass-bg); 
    backdrop-filter: blur(12px); 
    border: 1px solid var(--glass-border); 
    border-radius: 20px; 
    padding: 15px; 
    transition: 0.4s ease;
    max-width: 350px; /* Batas maksimal agar tidak melar */
    width: 100%;
}
        .glass-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .card-img { position: relative; border-radius: 15px; overflow: hidden; height: 220px; }
        .card-img img { width: 100%; height: 100%; object-fit: cover; }
        .price { position: absolute; bottom: 10px; right: 10px; background: rgba(0,0,0,0.6); backdrop-filter: blur(5px); padding: 5px 12px; border-radius: 20px; font-weight: 600; font-size: 0.9rem; }
        .card-info { padding: 15px 5px 5px; }
        .btn-action { display: block; text-align: center; background: var(--accent); color: white; text-decoration: none; padding: 12px; border-radius: 12px; font-weight: 600; transition: 0.3s; margin-top: 15px; }
        .btn-action:hover { background: #d97548; }

         /* FOOTER STYLE */
        footer {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(15px);
            border-top: 1px solid var(--glass-border);
            padding: 4rem 5% 2rem;
            margin-top: 5rem;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        .footer-col h3 { color: var(--accent); margin-bottom: 1.5rem; font-size: 1.3rem; }
        .footer-col p { opacity: 0.8; line-height: 1.6; font-size: 0.95rem; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 12px; }
        .footer-col ul li a { color: var(--text-light); text-decoration: none; opacity: 0.8; transition: 0.3s; font-size: 0.95rem; }
        .footer-col ul li a:hover { color: var(--primary); opacity: 1; padding-left: 5px; }
        .social-icons a {
            display: inline-flex; width: 40px; height: 40px; background: var(--glass-bg);
            border: 1px solid var(--glass-border); border-radius: 50%;
            align-items: center; justify-content: center; color: white;
            margin-right: 10px; transition: 0.3s; font-size: 1.1rem;
        }
        .social-icons a:hover { background: var(--primary); transform: translateY(-3px); }
        .footer-bottom {
            text-align: center; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 0.85rem; opacity: 0.7; letter-spacing: 0.5px;
        }

    </style>
</head>
<body>
    <div class="bg-glow glow-1"></div>
    <div class="bg-glow glow-2"></div>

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

    <section class="destinations">
        <h1 style="font-size: 2.5rem; margin-bottom: 2rem;">Semua Destinasi Petualangan</h1>
        
        <div class="card-grid">
            @forelse($destinations as $dest)
                <div class="glass-card">
                    <div class="card-img">
                        @if($dest->image_path)
                            <img src="{{ asset('storage/' . $dest->image_path) }}" alt="{{ $dest->title }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Default Image">
                        @endif
                        <span class="price">{{ $dest->price_range }}</span>
                    </div>
                    <div class="card-info">
                        <h3>{{ $dest->title }}</h3>
                        <p style="opacity: 0.8; font-size: 0.9rem; margin-top: 5px;"><i class="fas fa-map-pin"></i> {{ $dest->location }}</p>
                        <a href="{{ route('destination.show', $dest->id) }}" class="btn-action">Lihat Detail & Guide</a>
                    </div>
                </div>
            @empty
                <p style="opacity: 0.7;">Belum ada daftar gunung yang diinput oleh admin.</p>
            @endforelse
        </div>
    </section>

    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <h3><i class="fas fa-mountain"></i> JOSHUA EXPLORE</h3>
                <p>Platform terpercaya untuk menemukan tour guide resmi dan berpengalaman. Kami berkomitmen untuk memutus rantai penipuan agar petualangan pendakianmu selalu aman dan nyaman.</p>
            </div>
            
            <div class="footer-col">
                <h3>Tautan Cepat</h3>
                <ul>
                    <li><a href="{{ route('home') }}"><i class="fas fa-angle-right"></i> Beranda</a></li>
                    <li><a href="{{ route('adventure') }}"><i class="fas fa-angle-right"></i> Katalog Destinasi</a></li>
                    <li><a href="{{ route('review.page') }}"><i class="fas fa-angle-right"></i> Review Pendaki</a></li>
                    <li><a href="{{ route('about') }}"><i class="fas fa-angle-right"></i> Tentang Kami</a></li>
                    <li><a href="{{ route('contact') }}"><i class="fas fa-angle-right"></i> Hubungi Kami</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Layanan Pelanggan</h3>
                <p style="margin-bottom: 10px;"><i class="fas fa-map-marker-alt" style="color: var(--accent); width: 20px;"></i> Batam, Kepulauan Riau</p>
                <p style="margin-bottom: 10px;"><i class="fas fa-envelope" style="color: var(--accent); width: 20px;"></i> support@joshuaexplore.com</p>
                <p style="margin-bottom: 20px;"><i class="fas fa-phone-alt" style="color: var(--accent); width: 20px;"></i> +62 821 7462 5526</p>
                
                <div class="social-icons">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            &copy; {{ date('Y') }} JOSHUA EXPLORE. Designed & Developed by JOSH Computer. All rights reserved.
        </div>
    </footer>
</body>
</html>