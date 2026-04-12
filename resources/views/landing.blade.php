<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Digitaka - Perpustakaan Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('image/favicon.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Jura:wght@400;600&family=Montserrat:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* 1. HERO SECTION */
        .hero-section {
            position: relative;
            background: url("{{ asset('image/perpus.jpg') }}") center center / cover no-repeat;
            height: 100vh;
            min-height: 700px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(14, 27, 61, 0.75); /* Dark blue overly */
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            width: 100%;
        }

        /* Navbar Absolute */
        .navbar-custom {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 10;
            padding: 20px 0;
        }

        .navbar-custom .nav-link {
            color: white !important;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin: 0 10px;
        }

        .navbar-custom .nav-link:hover {
            color: #4f8aff !important;
        }

        .hero-subtitle {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .hero-title {
            font-size: 56px;
            font-weight: 700;
            letter-spacing: 3px;
            margin-bottom: 20px;
        }

        .hero-line {
            width: 40px;
            height: 3px;
            background-color: #4f8aff;
            margin: 0 auto 20px auto;
        }

        .hero-desc {
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 50px;
        }

        /* Buttons */
        .btn-custom {
            padding: 12px 35px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            border-radius: 0;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-blue {
            background-color: #3b82f6;
            color: white;
            border: 2px solid #3b82f6;
        }
        .btn-blue:hover {
            background-color: #2563eb;
            border-color: #2563eb;
            color: white;
        }

        .btn-outline-custom {
            background-color: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.5);
        }
        .btn-outline-custom:hover {
            background-color: white;
            color: #0e1b3d;
        }

        .scroll-icon {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            width: 25px;
            height: 40px;
            border: 2px solid white;
            border-radius: 15px;
        }
        .scroll-icon::after {
            content: '';
            width: 3px;
            height: 8px;
            background: white;
            position: absolute;
            top: 6px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
            animation: scrollBounce 2s infinite;
        }
        @keyframes scrollBounce {
            0%, 20%, 50%, 80%, 100% {transform: translateX(-50%) translateY(0);}
            40% {transform: translateX(-50%) translateY(5px);}
            60% {transform: translateX(-50%) translateY(3px);}
        }

        /* 2. FITUR/EXPERTS */
        .features-section {
            padding: 80px 0;
            background-color: white;
            text-align: center;
        }

        .features-section h3 {
            font-weight: 700;
            font-size: 22px;
            max-width: 600px;
            margin: 0 auto 60px auto;
            line-height: 1.5;
        }

        .icon-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0 15px;
        }

        .icon-box i {
            color: #3b82f6;
            font-size: 40px;
            margin-bottom: 20px;
        }

        .icon-box h5 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .icon-box p {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
        }

        /* 3. COUNTER SECTION */
        .counter-section {
            background: url("{{ asset('image/perpus.jpg') }}") center center / cover no-repeat;
            position: relative;
            padding: 40px 0;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .counter-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(14, 27, 61, 0.9);
            z-index: 1;
        }

        .counter-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 20px;
            font-family: 'Jura', sans-serif;
            flex-wrap: wrap;
            justify-content: center;
        }

        .counter-content h4 {
            font-size: 20px;
            font-weight: 600;
            margin: 0;
            letter-spacing: 1px;
        }

        .digit-box-container {
            display: flex;
            gap: 2px;
        }

        .digit-box {
            background-color: transparent;
            border: 2px solid #3b82f6;
            color: white;
            font-size: 28px;
            font-weight: bold;
            width: 40px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }

        /* 4. SERVICES SECTION */
        .services-section {
            background-color: #f7f8f9;
            padding: 80px 0;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-heading h2 {
            font-size: 24px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .heading-line {
            width: 30px;
            height: 3px;
            background-color: #3b82f6;
            margin: 15px auto;
        }

        .section-heading p {
            font-size: 14px;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .service-card {
            background: #e9ecef;
            display: flex;
            flex-direction: column;
            height: 100%;
            border-radius: 0;
            overflow: hidden;
            transition: all 0.3s;
        }
        
        .service-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transform: translateY(-5px);
        }

        .service-content {
            padding: 30px;
            flex-grow: 1;
            position: relative;
        }

        .service-content h5 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .service-content p {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 40px; 
        }

        .arrow-btn {
            position: absolute;
            bottom: 25px;
            right: 25px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #3b82f6;
            color: #3b82f6;
            background: transparent;
            font-size: 20px;
            transition: 0.3s;
            cursor: pointer;
        }
        .arrow-btn:hover {
            background: #3b82f6;
            color: white;
        }

        .service-img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        /* 5. NEWS / CAROUSEL */
        .news-section {
            background-color: white;
            padding: 80px 0;
        }

        .news-item {
            display: flex;
            align-items: center;
            gap: 30px;
            max-width: 800px;
            margin: 0 auto;
            text-align: left;
        }

        .news-img {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            border: 4px solid #f0f0f0;
        }

        .news-text h4 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .news-text p {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .news-date {
            font-size: 12px;
            color: #aaa;
            font-weight: 600;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            filter: invert(50%);
            width: 3rem;
            height: 3rem;
        }

        /* 6. FOOTER */
        .footer {
            background-color: #0c1220;
            color: #8c98b6;
            padding: 50px 0 30px 0;
            font-size: 12px;
        }

        .footer .logo-img {
            width: 160px;
            margin-bottom: 20px;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border: 1px solid #233054;
            color: #8c98b6;
            text-decoration: none;
            margin-right: 10px;
            transition: 0.3s;
        }
        .social-icons a:hover {
            border-color: #3b82f6;
            color: #3b82f6;
        }

        .footer-contact h5 {
            color: white;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .btn-footer {
            background-color: transparent;
            border: 1px solid #3b82f6;
            color: #3b82f6;
            padding: 10px 20px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: 0.3s;
            text-decoration: none;
        }
        .btn-footer:hover {
            background-color: #3b82f6;
            color: white;
        }
    </style>
</head>
<body>

    <!-- 1. NAVBAR & HERO SECTION -->
    <header class="navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}">
                <img src="{{ asset('image/logoteks.png') }}" alt="Logo Digitaka" height="40" style="object-fit: contain;">
            </a>

            <nav class="d-none d-md-flex">
                <a href="#" class="nav-link">Beranda</a>
                <a href="#fitur" class="nav-link">Tentang Kami</a>
                <a href="#layanan" class="nav-link">Layanan</a>
            </nav>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('login') }}" class="nav-link p-0 text-white"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</a>
                <a href="{{ route('register') }}" class="nav-link d-none d-lg-block p-0 text-white">| ID</a>
            </div>
        </div>
    </header>

    <section class="hero-section">
        <div class="hero-content container">
            <div class="hero-subtitle">Membangun ekosistem literasi digital</div>
            <h1 class="hero-title">DIGITAKA PERPUSTAKAAN</h1>
            <div class="hero-line"></div>
            <div class="hero-desc">Sistem pengelolaan buku dan aktivitas untuk sekolah menengah</div>
            
            <div class="d-flex justify-content-center gap-3">
                <a href="#layanan" class="btn-custom btn-outline-custom">
                    <i class="bi bi-chevron-left d-none"></i> LAYANAN KAMI
                </a>
                <a href="{{ route('register') }}" class="btn-custom btn-blue">
                    GABUNG SEKARANG <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </div>
        
        <div class="scroll-icon"></div>
    </section>


    <!-- 2. FEATURES -->
    <section id="fitur" class="features-section">
        <div class="container">
            <h3>Kami adalah ahli dalam tata kelola fasilitas literasi dan siap membantu ekosistem sekolah Anda:</h3>

            <div class="row g-4">
                <div class="col-6 col-md-3">
                    <div class="icon-box">
                        <i class="bi bi-book"></i>
                        <h5>Akses Mudah</h5>
                        <p>Mempercepat pencarian literatur dengan pemindaian digital.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="icon-box">
                        <i class="bi bi-bar-chart-line"></i>
                        <h5>Optimalisasi Laporan</h5>
                        <p>Pantau pola peminjaman siswa dan kelola inventaris buku.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="icon-box">
                        <i class="bi bi-shield-check"></i>
                        <h5>Keamanan Data</h5>
                        <p>Mengurangi risiko kehilangan buku lewat sistem tracking digital.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="icon-box">
                        <i class="bi bi-gear"></i>
                        <h5>Simplifikasi Proses</h5>
                        <p>Mengubah administrasi perpustakaan menjadi lebih efisien.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- 3. COUNTER -->
    <section class="counter-section">
        <div class="counter-content">
            <h4>BUKU YANG TERSEDIA DALAM SISTEM:</h4>
            <div class="digit-box-container">
                <div class="digit-box">2</div>
                <div class="digit-box">8</div>
                <div class="digit-box">4</div>
                <div class="digit-box">5</div>
            </div>
            <h4>EKS</h4>
        </div>
    </section>


    <!-- 4. SERVICES -->
    <section id="layanan" class="services-section">
        <div class="container">
            <div class="section-heading">
                <h2>LAYANAN</h2>
                <div class="heading-line"></div>
                <p>Digitaka menjadi partner terpercaya sekolah dalam membangun sistem manajemen literasi digital terintegrasi sejak tahun ini.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-content">
                            <h5>Manajemen Peminjaman Digital</h5>
                            <p>Sistem inventarisasi dan rekapitulasi buku untuk mempermudah alur peminjaman. Proses pinjam-kembali menjadi cepat, serta pengelolaan denda keterlambatan berjalan transparan.</p>
                            <a href="{{ route('register') }}" class="arrow-btn"><i class="bi bi-arrow-right"></i></a>
                        </div>
                        <img src="{{ asset('image/perpus.jpg') }}" class="service-img" alt="Service 1">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-content">
                            <h5>Dashboard & Tracking Real-Time</h5>
                            <p>Kemudahan memantau kuantitas buku, performa baca siswa, dan sirkulasi koleksi perpustakaan dari satu panel khusus admin tanpa perlu membuka catatan manual.</p>
                            <a href="{{ route('login') }}" class="arrow-btn"><i class="bi bi-arrow-right"></i></a>
                        </div>
                        <img src="{{ asset('image/perpus.jpg') }}" class="service-img" alt="Service 2" style="filter: brightness(0.8);">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-content">
                            <h5>Kemudahan Akses Siswa</h5>
                            <p>Setiap siswa dapat mengeksplorasi e-katalog kapan saja. Mencari buku berdasarkan kategori atau penulis dengan interaktivitas yang adaptif untuk menunjang kegiatan belajar.</p>
                            <a href="{{ route('register') }}" class="arrow-btn"><i class="bi bi-arrow-right"></i></a>
                        </div>
                        <img src="{{ asset('image/perpus.jpg') }}" class="service-img" alt="Service 3" style="filter: sepia(0.5);">
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- 5. NEWS CAROUSEL -->
    <section class="news-section">
        <div class="container">
            <div class="section-heading">
                <h2>BERITA & KEGIATAN</h2>
                <div class="heading-line"></div>
            </div>

            <div id="newsCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">

                    <div class="carousel-item active">
                        <div class="news-item">
                            <img src="{{ asset('image/perpus.jpg') }}" alt="News" class="news-img">
                            <div class="news-text">
                                <h4>Penerapan Digitaka Meningkatkan Minat Baca Siswa Secara Signifikan</h4>
                                <p>Sistem interaktif Digitaka membantu siswa menemukan literasi relevan, memotong birokrasi perpustakaan, serta mendorong pertumbuhan sirkulasi koleksi buku baru.</p>
                                <span class="news-date">10/06/2026</span>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <div class="news-item">
                            <img src="{{ asset('image/perpus.jpg') }}" alt="News" class="news-img" style="filter: grayscale(1);">
                            <div class="news-text">
                                <h4>Program Perpustakaan Hijau, Modern, dan Cepat</h4>
                                <p>Perpustakaan tidak lagi memerlukan tumpukan kartu pinjam manual karena semua sudah tersinkronisasi lewat dashboard pintar terpusat.</p>
                                <span class="news-date">15/06/2026</span>
                            </div>
                        </div>
                    </div>

                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#newsCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#newsCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>


    <!-- 6. FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-md-4 mb-4 mb-md-0">
                    <img src="{{ asset('image/logoteks.png') }}" alt="Digitaka" class="logo-img">
                    <div class="social-icons">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                    </div>
                    <div class="mt-4">
                        &copy; 2026 Digitaka Perpustakaan.<br>
                        Semua Hak Dilindungi Dilindungi Undang-Undang.
                    </div>
                </div>

                <div class="col-md-4 mb-4 mb-md-0 d-flex flex-column align-items-md-center text-md-center">
                    <div class="footer-contact text-start">
                        <i class="bi bi-telephone text-primary float-start me-3 fs-3"></i>
                        <div>
                            <h5>0 (800) 700-93-28</h5>
                            <p class="mb-0">Layanan pengaduan keluhan<br>beroperasi dari pukul 08:00 - 18:00 WIB</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 text-md-end">
                    <a href="{{ route('register') }}" class="btn-footer mb-3 d-inline-block">GABUNG SEKARANG</a>
                    <p class="mb-0">Punya Pertanyaan? Kontak tim pelatih kami.<br>Email: <a href="mailto:info@digitaka.id" class="text-primary text-decoration-none">info@digitaka.id</a></p>
                </div>

            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
