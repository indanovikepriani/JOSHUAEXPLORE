<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - JOSHUA EXPLORE</title>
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
            overflow-x: hidden;
            position: relative;
        }

        /* Utilities */
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
        }

        /* Hero Section Baru (Full Background) */
        .hero {
            /* Background image ditumpuk dengan gradient agar teks tetap terbaca jelas */
            background: linear-gradient(to right, rgba(11, 46, 34, 0.95) 10%, rgba(21, 115, 81, 0.4) 100%), 
                        url('https://images.unsplash.com/photo-1522163182402-834f871fd851?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Efek parallax tipis saat discroll */
            min-height: 85vh;
            display: flex;
            align-items: center;
            padding: 0 5%;
            margin-bottom: 3rem;
            position: relative;
        }
        
        .hero-content { 
            max-width: 650px; 
            z-index: 2;
        }
        
        .hero-content h1 { font-size: 3.8rem; line-height: 1.1; margin-bottom: 1.5rem; text-shadow: 2px 2px 10px rgba(0,0,0,0.5); }
        .hero-content p { font-size: 1.1rem; margin-bottom: 2rem; opacity: 0.9; text-shadow: 1px 1px 5px rgba(0,0,0,0.5); line-height: 1.6; }
        
        /* Search Bar */
        .search-bar { display: flex; padding: 10px; border-radius: 50px; gap: 15px; margin-bottom: 20px; background: rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.3); }
        .input-group { display: flex; align-items: center; padding: 0 15px; gap: 10px; flex: 1; }
        .input-group input { background: transparent; border: none; color: white; outline: none; width: 100%; font-size: 1rem; }
        .input-group input::placeholder { color: rgba(255,255,255,0.7); }
        .btn-search { background: var(--primary); color: white; border: none; padding: 12px 30px; border-radius: 30px; cursor: pointer; transition: 0.2s; font-weight: bold; }
        .btn-search:hover { background: #10593e; transform: scale(1.05); }

        /* Destinations */
        .destinations { padding: 3rem 5% 5rem; }
        .card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; justify-content: center; }
        .glass-card { background: var(--glass-bg); backdrop-filter: blur(12px); border: 1px solid var(--glass-border); border-radius: 20px; padding: 15px; transition: 0.4s ease; max-width: 380px; width: 100%; justify-self: center; }
        .glass-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .card-img { position: relative; border-radius: 15px; overflow: hidden; height: 200px; }
        .card-img img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s ease; }
        .glass-card:hover .card-img img { transform: scale(1.1); }
        .price { position: absolute; bottom: 10px; right: 10px; background: rgba(0,0,0,0.6); backdrop-filter: blur(5px); padding: 5px 12px; border-radius: 20px; font-weight: 600; font-size: 0.9rem; }
        .card-info { padding: 15px 5px 5px; }
        .btn-action { display: block; text-align: center; background: var(--accent); color: white; text-decoration: none; border: none; padding: 10px; border-radius: 12px; cursor: pointer; font-weight: 600; transition: 0.3s; margin-top: 15px; width: 100%; }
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

        /* Modal Alerts */
        .alert-glass { position: fixed; top: 20px; right: 20px; background: rgba(21, 115, 81, 0.8); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3); color: white; padding: 15px 25px; border-radius: 10px; z-index: 9999; animation: slideIn 0.5s ease-out forwards, fadeOut 0.5s ease-out 3s forwards; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; visibility: hidden; } }

        /* Modal (Admin) */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(8px); z-index: 1000; justify-content: center; align-items: center; }
        .modal-content { width: 90%; max-width: 500px; padding: 30px; position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
        .close-btn { position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; color: white; opacity: 0.7; }
        .close-btn:hover { opacity: 1; }
    </style>
</head>
<body>

    <header style="position: absolute; width: 100%; z-index: 10; display: flex; justify-content: space-between; align-items: center; padding: 2rem 5%; background: linear-gradient(rgba(0,0,0,0.6), transparent);">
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

    @if(session('success'))
        <div class="alert-glass"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    <section class="hero">
        <div class="hero-content">
            <h1>Mulai Petualangan<br>Pendakianmu.</h1>
            <p>Jelajahi keindahan alam dan hubungi tour guide resmi lokal secara langsung untuk pengalaman mendaki yang aman, terpercaya, dan tak terlupakan tanpa perantara calo.</p>
            
            <form action="{{ route('home') }}" method="GET" class="search-bar glass">
                <div class="input-group">
                    <i class="fas fa-map-marker-alt"></i>
                    <input type="text" name="search" placeholder="Cari Gunung atau Lokasi..." value="{{ request('search') }}">
                </div>
                <button type="submit" class="btn-search">Cari</button>
            </form>

            @auth
                @if(auth()->user()->role == 'admin')
                    <button class="btn-search" onclick="openModal('destinasimodal')" style="background: var(--accent); margin-top: 15px;">
                        <i class="fas fa-plus"></i> Tambah Destinasi Baru
                    </button>
                @endif
            @endauth
        </div>
    </section>

    <section class="destinations">
        <h2 style="margin-bottom: 2rem; font-size: 2rem; text-align: center;">Destinasi Terpopuler</h2>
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
                        <h3 style="margin-top: 10px;">{{ $dest->title }}</h3>
                        <p style="opacity: 0.8; font-size: 0.9rem; margin-top: 5px;"><i class="fas fa-map-pin" style="color: var(--accent);"></i> {{ $dest->location }}</p>
                        <a href="{{ route('destination.show', $dest->id) }}" class="btn-action">Lihat Detail & Guide</a>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;" class="glass">
                    <h3 style="color: var(--accent);">Destinasi tidak ditemukan.</h3>
                    <p>Coba gunakan kata kunci pencarian yang lain.</p>
                </div>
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

    @auth
        @if(auth()->user()->role == 'admin')
            <div id="destinasimodal" class="modal-overlay">
                <div class="glass modal-content">
                    <span class="close-btn" onclick="closeModal('destinasimodal')">&times;</span>
                    <h3 style="margin-bottom: 15px;">Tambah Destinasi Wisata Baru</h3>
                    <form action="{{ route('destination.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="text" name="title" placeholder="Nama Gunung / Wisata" required class="modal-input">
                        <input type="text" name="location" placeholder="Lokasi (Contoh: Lombok, NTB)" required class="modal-input">
                        <input type="text" name="price_range" placeholder="Estimasi Biaya (Contoh: Rp 300k - Rp 900k)" required class="modal-input">
                        <textarea name="description" placeholder="Deskripsi lengkap jalur pendakian..." required class="modal-input" style="height: 100px; resize: none;"></textarea>
                        
                        <div style="text-align: left; margin: 10px 0;">
                            <label style="font-size: 0.85em; opacity: 0.8;">Foto Sampul Destinasi:</label>
                            <input type="file" name="image" accept="image/*" style="margin-top: 5px; color: white;">
                        </div>
                        
                        <button type="submit" class="btn-action" style="width: 100%; margin-top: 10px;">Simpan Destinasi</button>
                    </form>
                </div>
            </div>
        @endif
    @endauth

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>