<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    // 🔹 Dashboard / Cari Buku
    public function index()
    {
        $books = Book::with('category')->get();
        $categories = Category::all();

        return view('siswa.dashboard', compact('books', 'categories'));
    }

    // 🔹 Halaman Pinjam Buku
    public function pinjam()
    {
        $books = Book::with('category')->get();
        $categories = Category::all();

        return view('siswa.pinjam', compact('books', 'categories'));
    }

    // 🔹 Halaman Kembalikan Buku
    public function kembali()
    {
        $peminjaman = Peminjaman::with('book')
            ->where('user_id', Auth::id())
            ->where('status', 'dipinjam')
            ->get();

        return view('siswa.kembali', compact('peminjaman'));
    }

    // 🔹 Riwayat Peminjaman
    public function riwayat()
    {
        $riwayat = Peminjaman::with('book')
            ->where('user_id', Auth::id())
            ->get();

        return view('siswa.riwayat', compact('riwayat'));
    }
}
