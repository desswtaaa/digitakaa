<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DIGITAKA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light text-dark">

<!-- HEADER -->
<header class="py-4">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
           
            <span class="fs-4 fw-semibold">Digitaka</span>
        </div>

        @if (Route::has('login'))
            <nav>
                @auth
                    <a href="{{ url('/dashboard') }}" class="fw-semibold text-secondary me-3 text-decoration-none">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="fw-semibold text-secondary me-3 text-decoration-none">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-danger">Register</a>
                    @endif
                @endauth
            </nav>
        @endif
    </div>
</header>

<!-- HERO FULL SCREEN -->
<section class="position-relative vh-100">

    <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=80"
         class="w-100 h-100 position-absolute top-0 start-0"
         style="object-fit: cover;"
         alt="Library">

    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

    <div class="position-relative d-flex align-items-center justify-content-center text-center text-white h-100 px-4">
        <div>
            <h1 class="display-4 fw-bold mb-3">
                Where Every Page is an Experiment,
                Every Chapter is a Discovery.
            </h1>
            <p class="lead mb-4">
                Sistem perpustakaan digital modern untuk sekolah.
            </p>
            <a href="#" class="btn btn-danger btn-lg">
                Jelajahi Sekarang
            </a>
        </div>
    </div>

</section>
<!-- FEATURES -->
<section class="container mt-5">
    <div class="row text-center gy-4">
        <div class="col-md-4">
            <div class="d-flex align-items-start gap-3">
                <div class="text-danger fs-3">
                </div>
                <div class="text-start">
                    <h5 class="fw-bold text-danger">Access from anywhere.</h5>
                    <p class="text-muted small">Whether on desktop or mobile device.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="d-flex align-items-start gap-3">
                <div class="text-danger fs-3">
                </div>
                <div class="text-start">
                    <h5 class="fw-bold text-danger">Easy Book Borrowing.</h5>
                    <p class="text-muted small">Simple and efficient borrowing process.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="d-flex align-items-start gap-3">
                <div class="text-danger fs-3">
                </div>
                <div class="text-start">
                    <h5 class="fw-bold text-danger">Fast Book Search</h5>
                    <p class="text-muted small">Smart search to find books quickly.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CATEGORIES -->
<section class="container mt-5 mb-5">
    <div class="bg-white border rounded-4 p-4 shadow-sm">
        <h4 class="fw-semibold mb-4">Categories</h4>

        <div class="row text-center gy-4">
            @for ($i = 0; $i < 7; $i++)
                <div class="col-6 col-md-2">
                    <div class="d-flex flex-column align-items-center">
                        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center mb-2"
                             style="width:60px;height:60px;">
                        </div>
                        <small class="fw-semibold">
                            Sports, Travel & Tourism
                        </small>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>