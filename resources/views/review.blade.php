<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Pendaki - JOSHUA EXPLORE</title>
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
        .glow-2 { top: 30%; right: -5%; width: 400px; height: 400px; background: rgba(242, 140, 94, 0.3); }

        .glass { background: var(--glass-bg); backdrop-filter: blur(12px); border: 1px solid var(--glass-border); border-radius: 20px; }

        /* Header Navigasi */
        header { display: flex; justify-content: space-between; align-items: center; padding: 2rem 5%; }
        .logo { font-size: 1.5rem; font-weight: 700; color: white; text-decoration: none; }
        nav a { color: var(--text-light); text-decoration: none; margin: 0 1.2rem; transition: 0.3s; font-size: 0.95rem; }
        nav a:hover { color: var(--accent); }
        .btn-contact { background: var(--glass-bg); border: 1px solid var(--glass-border); color: white; padding: 10px 24px; border-radius: 30px; cursor: pointer; text-decoration: none; transition: 0.3s; }
        .btn-contact:hover { background: white; color: var(--bg-color); }

        /* Review Section */
        .review-container { padding: 2rem 5% 5rem; max-width: 1200px; margin: auto; }
        .page-title { font-size: 2.5rem; margin-bottom: 1rem; text-align: center; }
        .page-subtitle { text-align: center; opacity: 0.8; margin-bottom: 3rem; }

        .review-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; }
        
        .review-card { padding: 25px; transition: transform 0.3s ease; display: flex; flex-direction: column; justify-content: space-between; }
        .review-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.3); }
        
        .review-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 15px; }
        .reviewer-name { font-size: 1.1rem; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .dest-badge { background: rgba(242, 140, 94, 0.2); color: var(--accent); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; border: 1px solid rgba(242, 140, 94, 0.4); }
        
        .stars { color: #f1c40f; font-size: 1.1rem; margin-bottom: 15px; }
        .comment { font-style: italic; line-height: 1.6; opacity: 0.9; font-size: 0.95rem; }
        
        .empty-state { text-align: center; padding: 3rem; width: 100%; grid-column: 1 / -1; }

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

    <div class="review-container">
        <h1 class="page-title">Apa Kata Pendaki?</h1>
        <p class="page-subtitle">Kumpulan pengalaman nyata dari para petualang bersama Tour Guide resmi kami.</p>

        <div class="review-grid">
            @forelse($reviews as $review)
                <div class="glass review-card">
                    <div>
                        <div class="review-header">
                            <span class="reviewer-name"><i class="fas fa-user-circle"></i> {{ $review->user->name }}</span>
                            <span class="dest-badge"><i class="fas fa-map-marker-alt"></i> {{ $review->destination->title ?? 'Destinasi Terhapus' }}</span>
                        </div>
                        
                        <div class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        
                        <p class="comment">"{{ $review->comment }}"</p>
                    </div>
                </div>
            @empty
                <div class="glass empty-state">
                    <h3 style="color: var(--accent); margin-bottom: 10px;">Belum ada review.</h3>
                    <p>Jadilah yang pertama memberikan ulasan setelah menyelesaikan pendakian!</p>
                </div>
            @endforelse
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