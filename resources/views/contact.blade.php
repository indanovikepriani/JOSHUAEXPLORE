<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - JOSHUA EXPLORE</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { --bg-color: #0b2e22; --primary: #157351; --accent: #f28c5e; --text-light: #ffffff; --glass-bg: rgba(255, 255, 255, 0.08); --glass-border: rgba(255, 255, 255, 0.2); }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-light); overflow-x: hidden; position: relative; }
        .bg-glow { position: absolute; border-radius: 50%; filter: blur(100px); z-index: -1; }
        .glow-1 { top: -10%; left: -10%; width: 500px; height: 500px; background: rgba(21, 115, 81, 0.6); }
        .glow-2 { top: 20%; right: -5%; width: 400px; height: 400px; background: rgba(242, 140, 94, 0.3); }
        .glass { background: var(--glass-bg); backdrop-filter: blur(12px); border: 1px solid var(--glass-border); border-radius: 20px; }
        
        header { display: flex; justify-content: space-between; align-items: center; padding: 2rem 5%; }
        .logo { font-size: 1.5rem; font-weight: 700; color: white; text-decoration: none; }
        nav a { color: var(--text-light); text-decoration: none; margin: 0 1.5rem; transition: 0.3s; }
        nav a:hover { color: var(--accent); }
        
        .contact-container { max-width: 1000px; margin: 2rem auto 5rem; padding: 0 5%; display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; }
        
        .contact-info { padding: 2rem; }
        .contact-info h1 { font-size: 2.5rem; margin-bottom: 1rem; }
        .contact-info p { opacity: 0.8; margin-bottom: 2rem; }
        .info-item { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
        .info-item i { color: var(--accent); font-size: 1.5rem; }
        
        .contact-form { padding: 2.5rem; }
        .input-group { margin-bottom: 15px; }
        .contact-form input, .contact-form textarea { width: 100%; padding: 15px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 12px; color: white; outline: none; transition: 0.3s; font-family: 'Poppins', sans-serif; }
        .contact-form input:focus, .contact-form textarea:focus { border-color: var(--primary); background: rgba(255, 255, 255, 0.1); }
        .btn-submit { width: 100%; background: var(--primary); color: white; border: none; padding: 15px; border-radius: 12px; cursor: pointer; font-weight: 600; font-size: 1rem; transition: 0.3s; }
        .btn-submit:hover { background: #10593e; }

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

    <div class="contact-container">
        <div class="contact-info glass">
            <h1>Hubungi Kami</h1>
            <p>Punya pertanyaan terkait layanan tour guide, atau mengalami kendala saat memesan? Tim kami siap membantu petualanganmu.</p>
            
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <strong>Kantor Pusat</strong>
                    <p style="opacity: 0.7; margin-bottom: 0;">Kota Batam, Kepulauan Riau</p>
                </div>
            </div>
            
            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <strong>Email Bantuan</strong>
                    <p style="opacity: 0.7; margin-bottom: 0;">support@joshuaexplore.com</p>
                </div>
            </div>

            <div class="info-item">
                <i class="fas fa-phone-alt"></i>
                <div>
                    <strong>Layanan Pelanggan</strong>
                    <p style="opacity: 0.7; margin-bottom: 0;">+62 821 7462 5526/p>
                </div>
            </div>
        </div>

        <div class="contact-form glass">
            <h2 style="margin-bottom: 20px;">Kirim Pesan</h2>
            <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Pesan berhasil dikirim! Tim kami akan segera merespons.');">
                <div class="input-group">
                    <input type="text" placeholder="Nama Lengkap" required>
                </div>
                <div class="input-group">
                    <input type="email" placeholder="Alamat Email" required>
                </div>
                <div class="input-group">
                    <input type="text" placeholder="Subjek Pesan" required>
                </div>
                <div class="input-group">
                    <textarea placeholder="Tulis pesan atau pertanyaan Anda di sini..." rows="5" required style="resize: none;"></textarea>
                </div>
                <button type="submit" class="btn-submit">Kirim Pesan</button>
            </form>
        </div>
    </div>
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