<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Peminjaman;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBooks' => Book::count(),
            'totalCategories' => Category::count(),
            'totalUsers' => User::count(),
            'totalPinjam' => Peminjaman::count(),
        ]);
    }

    public function books()
    {
        $books = Book::with('category')->get();
        return view('admin.books', compact('books'));
    }

    public function categories()
    {
        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }

    public function peminjaman()
    {
        $peminjaman = Peminjaman::with('book', 'user')->get();
        return view('admin.peminjaman', compact('peminjaman'));
    }
}
