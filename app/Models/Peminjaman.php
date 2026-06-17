<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_id', 'buku_id', 'status', 'tanggal_pinjam', 'tanggal_kembali_rencana', 'tanggal_kembali_aktual'])]
class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    public function denda(): HasOne
    {
        return $this->hasOne(Denda::class, 'peminjaman_id');
    }
}
