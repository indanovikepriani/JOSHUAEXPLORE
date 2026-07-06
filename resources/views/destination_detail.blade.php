<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Destinasi - JOSHUA EXPLORE</title>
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

        /* Background Glow */
        .bg-glow { position: absolute; border-radius: 50%; filter: blur(100px); z-index: -1; }
        .glow-1 { top: -10%; left: -10%; width: 500px; height: 500px; background: rgba(21, 115, 81, 0.6); }
        .glow-2 { top: 20%; right: -5%; width: 400px; height: 400px; background: rgba(242, 140, 94, 0.3); }

        /* Utilities */
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
        }

        /* Buttons & Inputs */
        .btn-action { display: block; text-align: center; background: var(--accent); color: white; text-decoration: none; border: none; padding: 10px; border-radius: 12px; cursor: pointer; font-weight: 600; transition: 0.3s; width: 100%; margin-top: 10px; }
        .btn-action:hover { background: #d97548; }
        .btn-search { background: var(--primary); color: white; border: none; padding: 12px 20px; border-radius: 12px; cursor: pointer; transition: 0.2s; font-weight: bold; }
        .btn-search:hover { background: #10593e; transform: scale(1.05); }
        .modal-input { width: 100%; padding: 12px; margin: 10px 0; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; color: white; outline: none; }

        /* Layout Grid */
        .card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; }
        .review-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
        .glass-card { background: var(--glass-bg); backdrop-filter: blur(12px); border: 1px solid var(--glass-border); border-radius: 20px; padding: 15px; transition: 0.4s ease; text-align: center; }
        .review-card { padding: 20px; border-radius: 15px; }

        /* Modals */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(8px); z-index: 1000; justify-content: center; align-items: center; }
        .modal-content { width: 90%; max-width: 500px; padding: 30px; position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.5); max-height: 90vh; overflow-y: auto; }
        .close-btn { position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; color: white; opacity: 0.7; }
        .close-btn:hover { opacity: 1; }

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


        /* Alerts */
        .alert-glass { position: fixed; top: 20px; right: 20px; background: rgba(21, 115, 81, 0.8); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3); color: white; padding: 15px 25px; border-radius: 10px; z-index: 9999; box-shadow: 0 10px 30px rgba(0,0,0,0.3); animation: slideIn 0.5s ease-out forwards, fadeOut 0.5s ease-out 3s forwards; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; visibility: hidden; } }
    </style>
</head>
<body>
    <div class="bg-glow glow-1"></div>
    <div class="bg-glow glow-2"></div>

    @if(session('success'))
        <div class="alert-glass">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert-glass" style="background: rgba(231, 76, 60, 0.8);">
            <i class="fas fa-exclamation-circle"></i> 
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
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

    <div style="padding: 2rem 5%; max-width: 1200px; margin: auto;">
        <a href="{{ route('home') }}" class="btn-action" style="background: var(--glass-bg); width: auto; display: inline-block; margin-bottom: 20px; padding: 10px 20px;">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="glass" style="padding: 30px;">
            <h1 style="font-size: 2.5rem; margin-bottom: 10px;">{{ $destination->title }}</h1>
            <p style="color: var(--accent); font-weight: 600; font-size: 1.1rem; margin-bottom: 20px;">
                <i class="fas fa-map-marker-alt"></i> {{ $destination->location }} &nbsp;|&nbsp; 
                <i class="fas fa-tags"></i> {{ $destination->price_range }}
            </p>
            
            @if($destination->image_path)
                <img src="{{ asset('storage/' . $destination->image_path) }}" alt="{{ $destination->title }}" style="width: 100%; max-height: 450px; object-fit: cover; border-radius: 15px; margin-bottom: 20px;">
            @endif
            
            <p style="line-height: 1.8; opacity: 0.9;">{{ $destination->description }}</p>
        </div>

        @auth
            @if(auth()->user()->role == 'admin')
                <div class="admin-panel glass" style="padding: 20px; margin-top: 20px; border-left: 5px solid var(--accent);">
                    <h3 style="margin-bottom: 15px;"><i class="fas fa-user-shield"></i> Mode Admin Aktif</h3>
                    
                    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                        <button class="btn-search" onclick='openEditModal(@json($destination->title), @json($destination->location), @json($destination->price_range), @json($destination->description))'>
                            <i class="fas fa-edit"></i> Edit Destinasi
                        </button>
                        
                        <button class="btn-search" onclick="openModal('guidemodal')" style="background: #157351;">
                            <i class="fas fa-user-plus"></i> Tambah Tour Guide
                        </button>

                        <form action="{{ route('destination.destroy', $destination->id) }}" method="POST" style="margin: 0;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-action" style="background: #e74c3c; width: auto; padding: 12px 20px; margin-top: 0;" onclick="return confirm('Yakin ingin menghapus destinasi ini secara permanen?')">
                                <i class="fas fa-trash"></i> Hapus Destinasi
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        @endauth

        <h2 style="margin-top: 40px; margin-bottom: 20px;">Tour Guide Resmi</h2>
        <div class="card-grid">
            @forelse($destination->tourGuides as $guide)
                <div class="glass-card" style="padding: 25px 15px; text-align: center;">
                    <img src="{{ asset('storage/' . $guide->photo_path) }}" alt="Foto Pemandu Resmi" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; border: 2px solid var(--accent);">
                    
                    <h4>{{ $guide->name }} ({{ $guide->age }} thn)</h4>
                    <p style="color: var(--accent); font-weight: 600; margin-bottom: 15px;">Rp {{ number_format($guide->price, 0, ',', '.') }}</p>

                    @auth
                        @if(auth()->user()->role == 'admin')
                            <div style="margin: 15px 0; text-align: center;">
                                <button class="btn-search" style="padding: 8px 15px; font-size: 0.85rem;" 
                                    onclick='openEditGuideModal("{{ $guide->id }}", @json($guide->name), "{{ $guide->age }}", "{{ $guide->phone_number }}", "{{ $guide->price }}")'>
                                    <i class="fas fa-edit"></i> Edit Guide
                                </button>
                            </div>
                        @endif
                    @endauth

                    @if($isLoggedIn)
                        <div class="contact-info" style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 12px;">
                            <p style="margin-bottom: 10px; font-size: 0.9rem; opacity: 0.9;">
                                <i class="fab fa-whatsapp" style="color: #25d366;"></i> +{{ $guide->phone_number }}
                            </p>
                            <a href="https://wa.me/{{ $guide->phone_number }}?text=Halo%20{{ urlencode($guide->name) }},%20saya%20tertarik%20menggunakan%20jasa%20Tour%20Guide%20resmi%20Anda%20untuk%20pendakian%20{{ urlencode($destination->title) }}." 
                               target="_blank" 
                               class="btn-action" 
                               style="text-decoration: none; display: block; background: #157351;">
                                <i class="fab fa-whatsapp"></i> Hubungi Sekarang
                            </a>
                        </div>
                    @else
                        <div class="locked-info" style="background: rgba(0,0,0,0.3); padding: 15px; border-radius: 12px;">
                            <p style="font-size: 0.9rem; color: #f28c5e; margin-bottom: 10px;">
                                <i class="fas fa-user-lock"></i> Kontak Terkunci
                            </p>
                            <a href="{{ route('login') }}" class="btn-action" style="background: #57606f; text-decoration: none; display: block;">
                                Login Untuk Menghubungi
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="glass" style="grid-column: 1/-1; padding: 20px; text-align: center; opacity: 0.7;">
                    <p><i class="fas fa-info-circle"></i> Belum ada tour guide resmi yang terdaftar untuk destinasi ini. Hubungi admin untuk informasi lebih lanjut.</p>
                </div>
            @endforelse
        </div>

        <div class="review-section" style="margin-top: 50px;">
            <h2 style="margin-bottom: 20px;">Review Pendaki</h2>
            
            <div class="review-grid" style="margin-bottom: 30px;">
                @forelse($destination->reviews as $review)
                    <div class="glass review-card">
                        <strong style="font-size: 1.1rem;"><i class="fas fa-user-circle"></i> {{ $review->user->name }}</strong>
                        <p style="color: #f1c40f; margin: 8px 0;">Rating: {{ $review->rating }}/5 <i class="fas fa-star"></i></p>
                        <p style="font-style: italic; opacity: 0.9;">"{{ $review->comment }}"</p>
                    </div>
                @empty
                    <p style="opacity: 0.7;">Jadilah yang pertama memberikan review untuk destinasi ini.</p>
                @endforelse
            </div>

            @auth
                <div class="glass" style="padding: 25px;">
                    <h4 style="margin-bottom: 15px;"><i class="fas fa-pen"></i> Tulis Pengalamanmu</h4>
                    <form action="{{ route('review.store', $destination->id) }}" method="POST">
                        @csrf
                        <select name="rating" required class="modal-input" style="width: 100%; max-width: 250px; margin-bottom: 15px; background: rgba(0,0,0,0.2);">
                            <option value="5">⭐⭐⭐⭐⭐ Sangat Baik</option>
                            <option value="4">⭐⭐⭐⭐ Baik</option>
                            <option value="3">⭐⭐⭐ Cukup</option>
                            <option value="2">⭐⭐ Kurang</option>
                            <option value="1">⭐ Buruk</option>
                        </select>
                        <textarea name="comment" placeholder="Bagaimana kondisi jalur dan pelayanan guide?" required class="modal-input" style="height: 100px; resize: none; margin-bottom: 15px;"></textarea>
                        <button type="submit" class="btn-action" style="max-width: 200px;">Kirim Review</button>
                    </form>
                </div>
            @else
                <div class="glass" style="padding: 20px; text-align: center;">
                    <p>Silakan <a href="{{ route('login') }}" style="color: var(--accent); font-weight: bold;">Login</a> untuk membagikan pengalaman mendakimu.</p>
                </div>
            @endauth
        </div>
    </div>

    @auth
        @if(auth()->user()->role == 'admin')
            
            <div id="editdestinasimodal" class="modal-overlay">
                <div class="glass modal-content">
                    <span class="close-btn" onclick="closeModal('editdestinasimodal')">&times;</span>
                    <h3 style="margin-bottom: 20px;">Edit Detail Destinasi</h3>
                    
                    <form action="{{ route('destination.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="text" name="title" id="edit-title" placeholder="Nama Gunung / Wisata" required class="modal-input">
                        <input type="text" name="location" id="edit-location" placeholder="Lokasi Wisata" required class="modal-input">
                        <input type="text" name="price_range" id="edit-price_range" placeholder="Estimasi Biaya" required class="modal-input">
                        <textarea name="description" id="edit-description" placeholder="Deskripsi lengkap jalur pendakian..." required class="modal-input" style="height: 120px; resize: none;"></textarea>
                        
                        <div style="text-align: left; margin: 10px 0;">
                            <label style="font-size: 0.85em; opacity: 0.8;">Ganti Foto Sampul (Kosongkan jika tidak diubah):</label>
                            <input type="file" name="image" accept="image/*" style="margin-top: 5px; color: white;">
                        </div>
                        
                        <button type="submit" class="btn-action" style="margin-top: 15px;">Simpan Perubahan</button>
                    </form>
                </div>
            </div>

            <div id="guidemodal" class="modal-overlay">
                <div class="glass modal-content">
                    <span class="close-btn" onclick="closeModal('guidemodal')">&times;</span>
                    <h3 style="margin-bottom: 20px;">Registrasi Tour Guide Resmi</h3>
                    <form action="{{ route('admin.guide.store', $destination->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="text" name="name" placeholder="Nama Lengkap Pemandu" required class="modal-input">
                        <input type="number" name="age" placeholder="Umur (Contoh: 28)" required class="modal-input">
                        <input type="text" name="phone_number" placeholder="Nomor WhatsApp (Contoh: 6281234567)" required class="modal-input">
                        <input type="number" name="price" placeholder="Tarif Jasa Pemandu (Angka Saja)" required class="modal-input">
                        
                        <div style="text-align: left; margin: 10px 0;">
                            <label style="font-size: 0.85em; opacity: 0.8;">Foto Profil Pemandu:</label>
                            <input type="file" name="photo" accept="image/*" required style="margin-top: 5px; color: white;">
                        </div>
                        
                        <button type="submit" class="btn-action" style="margin-top: 10px;">Daftarkan Guide</button>
                    </form>
                </div>
            </div>

            <div id="editguidemodal" class="modal-overlay">
                <div class="glass modal-content">
                    <span class="close-btn" onclick="closeModal('editguidemodal')">&times;</span>
                    <h3 style="margin-bottom: 20px;">Edit Data Tour Guide</h3>
                    <form id="editGuideForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" id="edit-guide-name" placeholder="Nama Lengkap Pemandu" required class="modal-input">
                        <input type="number" name="age" id="edit-guide-age" placeholder="Umur" required class="modal-input">
                        <input type="text" name="phone_number" id="edit-guide-phone" placeholder="Nomor WhatsApp" required class="modal-input">
                        <input type="number" name="price" id="edit-guide-price" placeholder="Tarif Jasa Pemandu" required class="modal-input">
                        
                        <div style="text-align: left; margin: 10px 0;">
                            <label style="font-size: 0.85em; opacity: 0.8;">Ganti Foto (Kosongkan jika tidak diubah):</label>
                            <input type="file" name="photo" accept="image/*" style="margin-top: 5px; color: white;">
                        </div>
                        
                        <button type="submit" class="btn-action" style="margin-top: 15px;">Simpan Perubahan</button>
                    </form>
                </div>
            </div>

            

        @endif
    @endauth

    <script>
        // Buka Modal Umum
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        // Tutup Modal
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Buka Modal Edit Destinasi dan Isi Form Otomatis
        function openEditModal(title, location, price_range, description) {
            document.getElementById('edit-title').value = title;
            document.getElementById('edit-location').value = location;
            document.getElementById('edit-price_range').value = price_range;
            document.getElementById('edit-description').value = description;
            
            openModal('editdestinasimodal');
        }

        // Buka Modal Edit Guide & Isi Form Otomatis
        function openEditGuideModal(id, name, age, phone, price) {
            // Ubah action form ke rute update guide spesifik
            document.getElementById('editGuideForm').action = '/admin/guide/' + id;
            
            document.getElementById('edit-guide-name').value = name;
            document.getElementById('edit-guide-age').value = age;
            document.getElementById('edit-guide-phone').value = phone;
            document.getElementById('edit-guide-price').value = price;
            
            openModal('editguidemodal');
        }

        // Tutup modal jika klik di luar area form
        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay')) {
                event.target.style.display = 'none';
            }
        }
    </script>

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