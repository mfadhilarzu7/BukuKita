<?php

namespace App\Services;

use App\Models\Peminjaman;
use App\Models\Denda;
use Illuminate\Support\Carbon;

class DendaService
{
    // Konstanta tarif denda per hari (Rp 1.000)
    const DENDA_PER_HARI = 1000; 

    /**
     * Menghitung denda berdasarkan keterlambatan peminjaman.
     *
     * @param Peminjaman $peminjaman
     * @return Denda|null
     */
    public function hitung(Peminjaman $peminjaman): ?Denda
    {
        // 1. Tentukan tanggal kembali. Jika belum kembali (null), gunakan waktu sekarang (now())
        $kembali = $peminjaman->tanggal_kembali_aktual 
            ? Carbon::parse($peminjaman->tanggal_kembali_aktual) 
            : now();

        // 2. Hitung selisih hari. 
        // Parameter 'false' memastikan nilai bisa negatif jika belum melewati tenggat waktu
        $terlambat = Carbon::parse($peminjaman->tanggal_kembali_rencana)
                           ->diffInDays($kembali, false);

        // 3. Jika tidak terlambat (nilai <= 0), return null dan hapus denda jika sebelumnya ada
        if ($terlambat <= 0) {
            // Opsional: Hapus record denda jika user mengembalikan tepat waktu setelah sebelumnya sempat terlambat
            Denda::where('peminjaman_id', $peminjaman->id)->delete();
            return null;
        }

        // 4. Jika terlambat, buat atau perbarui data denda di database
        return Denda::updateOrCreate(
            ['peminjaman_id' => $peminjaman->id],
            [
                'hari_terlambat' => $terlambat,
                'total_denda'    => $terlambat * self::DENDA_PER_HARI,
                'status'         => 'belum_dibayar', // Tambahan umum untuk pelacakan status
            ]
        );
    }
}