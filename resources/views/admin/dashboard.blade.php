@extends('layouts.app')

@section('content')

<style>
.sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    background: #1e3a8a;
    color: white;
}

.sidebar a {
    display: block;
    padding: 12px 20px;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 8px;
    margin: 5px 10px;
}

.sidebar a.active, .sidebar a:hover {
    background: #2563eb;
    color: white;
}

.content {
    margin-left: 260px;
}

.card-stat {
    border: none;
    border-radius: 15px;
}

.badge-status {
    font-size: 12px;
}
</style>

<div class="d-flex">

    <!-- 🔵 SIDEBAR -->
    <div class="sidebar p-3">
        <h5 class="mb-4"> Perpustakaan</h5>

        <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('admin.books') }}">Buku</a>
        <a href="{{ route('admin.categories') }}">Kategori</a>
        <a href="{{ route('admin.peminjaman') }}">Transaksi</a>

        <hr>

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           Keluar
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>

    <!-- 🔶 CONTENT -->
    <div class="content p-4 w-100">

        <h4>Dashboard</h4>
        <p class="text-muted">Selamat datang, admin</p>

        <!-- 🔢 CARD STAT -->
        <div class="row mb-4">

            <div class="col-md-3">
                <div class="card card-stat p-3 shadow-sm">
                    <h6>Total Buku</h6>
                    <h3>42</h3>
                    <small class="text-muted">5 judul berbeda</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat p-3 shadow-sm">
                    <h6>Anggota Aktif</h6>
                    <h3>4</h3>
                    <small class="text-muted">Siswa terdaftar</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat p-3 shadow-sm">
                    <h6>Sedang Dipinjam</h6>
                    <h3>2</h3>
                    <small class="text-muted">Transaksi aktif</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat p-3 shadow-sm">
                    <h6>Terlambat</h6>
                    <h3>1</h3>
                    <small class="text-muted text-danger">Perlu tindakan</small>
                </div>
            </div>

        </div>

        <!-- 🔁 TRANSAKSI TERBARU -->
        <div class="card p-4 rounded-4 shadow-sm mb-4">
            <h6>Transaksi Terbaru</h6>

            <div class="mt-3">

                <div class="d-flex justify-content-between border p-3 rounded mb-2">
                    <div>
                        <strong>Laskar Pelangi</strong><br>
                        <small>Dipinjam oleh Ahmad Rizki</small>
                    </div>
                    <span class="badge bg-success badge-status">Dikembalikan</span>
                </div>

                <div class="d-flex justify-content-between border p-3 rounded mb-2">
                    <div>
                        <strong>Matematika SMA</strong><br>
                        <small>Dipinjam oleh Siti</small>
                    </div>
                    <span class="badge bg-primary badge-status">Dipinjam</span>
                </div>

                <div class="d-flex justify-content-between border p-3 rounded">
                    <div>
                        <strong>Bumi Manusia</strong><br>
                        <small>Dipinjam oleh Dewi</small>
                    </div>
                    <span class="badge bg-danger badge-status">Terlambat</span>
                </div>

            </div>
        </div>

        <!-- 📚 BUKU POPULER -->
        <div class="card p-4 rounded-4 shadow-sm">
            <h6>Buku Populer</h6>

            <ul class="list-group list-group-flush mt-3">
                <li class="list-group-item d-flex justify-content-between">
                    Laskar Pelangi
                    <span>Stok: 5</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    Bumi Manusia
                    <span>Stok: 3</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    Matematika SMA
                    <span>Stok: 10</span>
                </li>
            </ul>
        </div>

    </div>

</div>

@endsection
