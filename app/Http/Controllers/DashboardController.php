<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Denda;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'petugas') {
            // Admin/Petugas View

            // 1. Total Buku
            $totalBukuStock = Buku::sum('stok');
            $formattedTotalBuku = number_format($totalBukuStock);
            // Dynamic count of new books this month
            $newBooksThisMonth = Buku::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count();
            
            // 2. Dipinjam
            $totalDipinjam = Peminjaman::where('status', 'dipinjam')->count();
            $totalMahasiswa = User::where('role', 'mahasiswa')->count();

            // 3. Terlambat
            $totalTerlambat = Peminjaman::where('status', 'terlambat')
                ->orWhere(function($query) {
                    $query->where('status', 'dipinjam')
                          ->where('tanggal_kembali_rencana', '<', Carbon::today());
                })
                ->count();

            // 4. Denda Aktif
            $dendaAktifVal = Denda::where('status_bayar', 'belum')->sum('total_denda');
            if ($dendaAktifVal >= 1000) {
                $formattedDenda = 'Rp ' . ($dendaAktifVal / 1000) . 'k';
            } else {
                $formattedDenda = 'Rp ' . number_format($dendaAktifVal, 0, ',', '.');
            }

            // stats array
            $stats = [
                'total_buku' => $formattedTotalBuku,
                'total_buku_subtext' => "↑ {$newBooksThisMonth} buku baru bulan ini",
                'dipinjam' => $totalDipinjam,
                'dipinjam_subtext' => "dari {$totalMahasiswa} mahasiswa",
                'terlambat' => $totalTerlambat,
                'terlambat_subtext' => "perlu tindak lanjut",
                'denda' => $formattedDenda,
                'denda_subtext' => "belum dilunasi",
            ];

            // 5. Transaksi Terbaru (Latest 5 Transactions)
            $latestTransactions = Peminjaman::with(['user', 'buku'])
                ->latest('id')
                ->take(5)
                ->get()
                ->map(function ($peminjaman) {
                    // Map statuses dynamically relative to current date
                    $status = 'Aktif';
                    $pillClass = 'text-emerald-400 bg-emerald-500/10 border border-emerald-500/20';

                    if ($peminjaman->status === 'dikembalikan') {
                        $status = 'Kembali';
                        $pillClass = 'text-gray-400 bg-gray-500/10 border border-gray-500/20';
                    } elseif ($peminjaman->status === 'terlambat' || ($peminjaman->status === 'dipinjam' && Carbon::parse($peminjaman->tanggal_kembali_rencana)->isPast() && !Carbon::parse($peminjaman->tanggal_kembali_rencana)->isToday())) {
                        $status = 'Terlambat';
                        $pillClass = 'text-rose-400 bg-rose-500/10 border border-rose-500/20';
                    } elseif ($peminjaman->status === 'dipinjam') {
                        $dueDate = Carbon::parse($peminjaman->tanggal_kembali_rencana);
                        $daysDiff = Carbon::today()->diffInDays($dueDate, false);
                        if ($daysDiff >= 0 && $daysDiff <= 2) {
                            $status = 'Hampir jatuh';
                            $pillClass = 'text-amber-400 bg-amber-500/10 border border-amber-500/20';
                        }
                    }

                    return [
                        'id' => $peminjaman->id,
                        'mahasiswa' => $peminjaman->user->name ?? 'N/A',
                        'buku' => $peminjaman->buku->judul ?? 'N/A',
                        'tgl_kembali' => Carbon::parse($peminjaman->tanggal_kembali_rencana)->format('d Jun Y'),
                        'status' => $status,
                        'pill_class' => $pillClass,
                    ];
                });

            // 6. Buku Populer (Top 3 borrowed books)
            $popularBooks = Buku::withCount('peminjamans')
                ->orderBy('peminjamans_count', 'desc')
                ->take(3)
                ->get();

            return view('admin.dashboard', compact('stats', 'latestTransactions', 'popularBooks'));
        }

        // Student/Mahasiswa View
        
        // 1. Fetch library catalog with search
        $search = $request->query('search');
        $bukus = Buku::when($search, function($query, $s) {
            $query->where('judul', 'like', "%{$s}%")
                  ->orWhere('penulis', 'like', "%{$s}%")
                  ->orWhere('isbn', 'like', "%{$s}%");
        })->paginate(8)->withQueryString();

        // 2. Fetch all borrowings for this student
        $myLoans = Peminjaman::with(['buku', 'denda'])
            ->where('user_id', $user->id)
            ->latest('id')
            ->get()
            ->map(function ($peminjaman) {
                $status = 'Aktif';
                $pillClass = 'text-emerald-400 bg-emerald-500/10 border border-emerald-500/20';

                if ($peminjaman->status === 'dikembalikan') {
                    $status = 'Kembali';
                    $pillClass = 'text-zinc-500 bg-zinc-500/10 border border-zinc-500/20';
                } elseif ($peminjaman->status === 'terlambat' || ($peminjaman->status === 'dipinjam' && Carbon::parse($peminjaman->tanggal_kembali_rencana)->isPast() && !Carbon::parse($peminjaman->tanggal_kembali_rencana)->isToday())) {
                    $status = 'Terlambat';
                    $pillClass = 'text-rose-400 bg-rose-500/10 border border-rose-500/20';
                } elseif ($peminjaman->status === 'dipinjam') {
                    $dueDate = Carbon::parse($peminjaman->tanggal_kembali_rencana);
                    $daysDiff = Carbon::today()->diffInDays($dueDate, false);
                    if ($daysDiff >= 0 && $daysDiff <= 2) {
                        $status = 'Hampir jatuh';
                        $pillClass = 'text-amber-400 bg-amber-500/10 border border-amber-500/20';
                    }
                }

                return [
                    'id' => $peminjaman->id,
                    'buku' => $peminjaman->buku,
                    'tanggal_pinjam' => Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y'),
                    'tanggal_kembali_rencana' => Carbon::parse($peminjaman->tanggal_kembali_rencana)->format('d M Y'),
                    'tanggal_kembali_aktual' => $peminjaman->tanggal_kembali_aktual ? Carbon::parse($peminjaman->tanggal_kembali_aktual)->format('d M Y') : '-',
                    'status' => $status,
                    'pill_class' => $pillClass,
                    'denda' => $peminjaman->denda,
                ];
            });

        // 3. Stats
        $dipinjamCount = Peminjaman::where('user_id', $user->id)->where('status', 'dipinjam')->count();
        $terlambatCount = Peminjaman::where('user_id', $user->id)
            ->where(function($q) {
                $q->where('status', 'terlambat')
                  ->orWhere(function($sub) {
                      $sub->where('status', 'dipinjam')
                          ->where('tanggal_kembali_rencana', '<', Carbon::today());
                  });
            })->count();
            
        $unpaidFinesSum = Denda::whereHas('peminjaman', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status_bayar', 'belum')->sum('total_denda');

        $stats = [
            'dipinjam' => $dipinjamCount,
            'terlambat' => $terlambatCount,
            'denda_aktif' => 'Rp ' . number_format($unpaidFinesSum, 0, ',', '.'),
        ];

        return view('dashboard', compact('bukus', 'myLoans', 'stats'));
    }
}
