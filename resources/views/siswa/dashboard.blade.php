@extends('layouts.app')

@section('content')
<style>
.card-hover {
    transition: 0.3s;
    cursor: pointer;
    border: 2px solid transparent;
}

.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.card-active {
    border: 2px solid #0d6efd; /* biru bootstrap */
    box-shadow: 0 0 0 4px rgba(13,110,253,0.15);
}
</style>

<div class="row mb-4">

    <!-- Pinjam -->
    <div class="col-md-3">
        <a href="{{ route('pinjam') }}" class="text-decoration-none">
            <div class="card text-center p-4 rounded-4 shadow-sm card-hover
                {{ request()->routeIs('siswa.pinjam') ? 'card-active' : '' }}">
                <i class="bi bi-book fs-1
                    {{ request()->routeIs('siswa.pinjam') ? 'text-primary' : 'text-dark' }}"></i>
                <h5 class="mt-3 text-dark">Pinjam Buku</h5>
            </div>
        </a>
    </div>

    <!-- Kembalikan -->
    <div class="col-md-3">
        <a href="#" class="text-decoration-none">
            <div class="card text-center p-4 rounded-4 shadow-sm card-hover">
                <i class="bi bi-arrow-return-left fs-1 text-dark"></i>
                <h5 class="mt-3 text-dark">Kembalikan Buku</h5>
            </div>
        </a>
    </div>

    <!-- Cari -->
    <div class="col-md-3">
        <a href="{{ route('siswa.dashboard') }}" class="text-decoration-none">
        <div class="card text-center p-4 rounded-4 shadow-sm card-hover">
            <i class="bi bi-search fs-1 text-dark"></i>
            <h5 class="mt-3">Cari Buku</h5>
        </div>
    </div>

    <!-- Riwayat -->
    <div class="col-md-3">
        <div class="card text-center p-4 rounded-4 shadow-sm card-hover">
            <i class="bi bi-clock-history fs-1 text-dark"></i>
            <h5 class="mt-3">Riwayat</h5>
        </div>
    </div>

</div>
<div class="card p-4 rounded-4 shadow-sm">

    <!-- Search -->
    <input type="text" class="form-control mb-3"
           placeholder="Cari buku berdasarkan">

    <!-- Category -->
    <div class="mb-3">
        <button class="btn btn-dark btn-sm">Semua kategori</button>
        @foreach($categories as $category)
            <button class="btn btn-light btn-sm">
                {{ $category->nama_kategori }}
            </button>
        @endforeach
    </div>

    <!-- Book List -->
    <div class="row">
        @foreach($books as $book)
        <div class="col-md-4 mb-4">
            <div class="card p-3 rounded-4 shadow-sm">
                <h6>{{ $book->judul }}</h6>
                <small>{{ $book->penulis }}</small><br>
                <small>{{ $book->tahun_terbit }}</small>

                <hr>

                <small>ISBN: {{ $book->ISBN }}</small><br>
                <small>Kategori: {{ $book->category->nama_kategori ?? '-' }}</small>

                <span class="badge bg-success mt-2">
                    Tersedia ({{ $book->stok }})
                </span>
            </div>
        </div>
        @endforeach
    </div>

</div>

@endsection
