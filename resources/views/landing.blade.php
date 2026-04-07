<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Digitaka</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .hero {
            background: url("{{ asset('image/perpus.jpg') }}") center center / cover no-repeat;
            color: white;
            padding: 120px 0;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(30, 55, 102, 0.7);
        }

        .hero .container {
            position: relative;
            z-index: 2;
        }

        .btn-primary {
            background-color: #1e3766 !important;
            border: none;
        }

        .btn-primary:hover {
            background-color: #162b4f !important;
        }

        .btn-light {
            background-color: white;
            color: #1e3766;
            border: none;
        }

        .btn-light:hover {
            background-color: #f0f0f0;
        }

        .feature-card {
            border-radius: 20px;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .section-title {
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container d-flex align-items-center">

        <img src="{{ asset('image/logo_dark.png') }}"
             alt="Logo Digitaka"
             width="100"
             class="mb-3">

        <div class="ms-auto">
            <a href="{{ route('register') }}" class="btn btn-primary">
                Daftar
            </a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero text-center">
    <div class="container">
        <h1 class="fw-bold">Selamat Datang di Digitaka</h1>
        <p class="mt-3">
            Sistem perpustakaan digital yang memudahkan pengelolaan buku,
            peminjaman, dan pencarian buku untuk siswa dan admin.
        </p>

        <a href="{{ route('register') }}" class="btn btn-light mt-4 px-4">
            Daftar Sekarang
        </a>
    </div>
</section>

<!-- INFORMASI -->
<section class="py-5">
    <div class="container text-center">
        <h3 class="section-title mb-4">Apa itu Digitaka?</h3>

        <p class="mx-auto" style="max-width: 700px;">
            Digitaka adalah aplikasi perpustakaan berbasis web yang dirancang untuk membantu
            sekolah dalam mengelola data buku, peminjaman, dan aktivitas siswa secara digital.
            Dengan sistem ini, proses peminjaman menjadi lebih cepat, mudah, dan terorganisir.
        </p>
    </div>
</section>

<!-- FITUR -->
<section class="bg-light py-5">
    <div class="container text-center">
        <h3 class="section-title mb-4">Fitur Utama</h3>

        <div class="row">

            <div class="col-md-3 mb-4">
                <div class="card p-4 feature-card">
                    <h5>Manajemen Buku</h5>
                    <p>Admin dapat mengelola data buku dengan mudah</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card p-4 feature-card">
                    <h5>Pencarian Buku</h5>
                    <p>Siswa dapat mencari buku dengan cepat</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card p-4 feature-card">
                    <h5>Peminjaman</h5>
                    <p>Proses peminjaman jadi lebih praktis</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card p-4 feature-card">
                    <h5>Dashboard</h5>
                    <p>Monitoring data secara real-time</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 text-center">
    <div class="container">
        <h3 class="fw-bold">Mulai Gunakan Digitaka Sekarang</h3>
        <p class="mt-2">Daftar untuk mulai menggunakan sistem</p>

        <a href="{{ route('register') }}" class="btn btn-primary mt-3 px-4">
            Daftar Sekarang
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-white text-center py-4">
    <small>© 2026 Digitaka - Perpustakaan Digital</small>
</footer>

</body>
</html>
