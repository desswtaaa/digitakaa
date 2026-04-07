<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'judul',
        'ISBN',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
        'category_id',
    ];

    // Relasi ke Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke Peminjaman
    public function peminjamans()
    {
        return $this->hasMany(borrows::class);
    }
}
