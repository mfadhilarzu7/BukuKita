<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['isbn', 'judul', 'penulis', 'penerbit', 'tahun_terbit', 'deskripsi', 'cover_url', 'stok'])]
class Buku extends Model
{
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}
