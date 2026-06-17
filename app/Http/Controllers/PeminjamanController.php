<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use App\Models\Denda;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $peminjamans = Peminjaman::with(['user', 'buku'])
            ->when($search, function($query, $search) {
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nim', 'like', "%{$search}%");
                })->orWhereHas('buku', function($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->when($status, function($query, $status) {
                if ($status === 'aktif') {
                    $query->where('status', 'dipinjam')
                          ->where('tanggal_kembali_rencana', '>=', Carbon::today());
                } elseif ($status === 'terlambat') {
                    $query->where('status', 'terlambat')
                          ->orWhere(function($q) {
                              $q->where('status', 'dipinjam')
                                ->where('tanggal_kembali_rencana', '<', Carbon::today());
                          });
                } elseif ($status === 'kembali') {
                    $query->where('status', 'dikembalikan');
                }
            })
            ->latest('id')
            ->paginate(15);

        // Get books list for drop-down in add-borrowing modal
        $books = Buku::where('stok', '>', 0)->orderBy('judul')->get();
        // Get student users list for drop-down
        $students = User::where('role', 'mahasiswa')->orderBy('name')->get();

        return view('admin.peminjaman.index', compact('peminjamans', 'books', 'students', 'search', 'status'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok <= 0) {
            return redirect()->back()->withErrors(['buku_id' => 'Stok buku ini sedang habis.']);
        }

        // Create Peminjaman
        Peminjaman::create([
            'user_id' => $request->user_id,
            'buku_id' => $request->buku_id,
            'status' => 'dipinjam',
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
            'tanggal_kembali_aktual' => null,
        ]);

        // Decrement book stock
        $buku->decrement('stok');

        return redirect()->route('admin.peminjaman.index')->with('success', 'Transaksi Peminjaman berhasil dicatat!');
    }

    /**
     * Handle return process.
     */
    public function kembali(Request $request, string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status === 'dikembalikan') {
            return redirect()->back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        $today = Carbon::today();
        $rencana = Carbon::parse($peminjaman->tanggal_kembali_rencana);
        
        // Update peminjaman
        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali_aktual' => $today,
        ]);

        // Increment book stock
        $peminjaman->buku->increment('stok');

        // Check if overdue to calculate fine
        if ($today->greaterThan($rencana)) {
            $daysOverdue = $today->diffInDays($rencana);
            $fineAmount = $daysOverdue * 5000; // Rp 5,000 per day

            // Create or update fine
            Denda::updateOrCreate(
                ['peminjaman_id' => $peminjaman->id],
                [
                    'hari_terlambat' => $daysOverdue,
                    'total_denda' => $fineAmount,
                    'status_bayar' => 'belum',
                ]
            );

            return redirect()->route('admin.peminjaman.index')->with('success', 'Buku berhasil dikembalikan! Terlambat ' . $daysOverdue . ' hari, denda sebesar Rp ' . number_format($fineAmount, 0, ',', '.') . ' telah dicatat.');
        }

        return redirect()->route('admin.peminjaman.index')->with('success', 'Buku berhasil dikembalikan tepat waktu!');
    }

    /**
     * Denda management index.
     */
    public function dendaIndex(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $dendas = Denda::with(['peminjaman.user', 'peminjaman.buku'])
            ->when($search, function($query, $search) {
                $query->whereHas('peminjaman.user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nim', 'like', "%{$search}%");
                });
            })
            ->when($status, function($query, $status) {
                $query->where('status_bayar', $status);
            })
            ->latest('id')
            ->paginate(15);

        return view('admin.denda.index', compact('dendas', 'search', 'status'));
    }

    /**
     * Pay active fine.
     */
    public function dendaBayar(string $id)
    {
        $denda = Denda::findOrFail($id);
        $denda->update([
            'status_bayar' => 'lunas',
        ]);

        return redirect()->route('admin.denda.index')->with('success', 'Denda berhasil dibayar lunas!');
    }

    /**
     * List users in admin panel.
     */
    public function penggunaIndex(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');

        $users = User::when($search, function($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
        })
        ->when($role, function($query, $role) {
            $query->where('role', $role);
        })
        ->orderBy('role')
        ->orderBy('name')
        ->paginate(15);

        return view('admin.pengguna.index', compact('users', 'search', 'role'));
    }

    /**
     * Export borrowings logs to CSV file.
     */
    public function eksporLaporan()
    {
        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename=laporan_peminjaman_' . date('Ymd_His') . '.csv',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0'
        ];

        $peminjamans = Peminjaman::with(['user', 'buku'])->orderBy('id', 'desc')->get();

        $callback = function() use ($peminjamans) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for proper excel formatting
            fputs($file, "\xEF\xBB\xBF");

            // Header row
            fputcsv($file, ['ID Peminjaman', 'Nama Mahasiswa', 'NIM', 'Judul Buku', 'ISBN', 'Tanggal Pinjam', 'Tenggat Kembali', 'Tanggal Aktual Kembali', 'Status']);

            foreach ($peminjamans as $pem) {
                fputcsv($file, [
                    $pem->id,
                    $pem->user->name ?? 'N/A',
                    $pem->user->nim ?? 'N/A',
                    $pem->buku->judul ?? 'N/A',
                    $pem->buku->isbn ?? 'N/A',
                    $pem->tanggal_pinjam,
                    $pem->tanggal_kembali_rencana,
                    $pem->tanggal_kembali_aktual ?? '-',
                    strtoupper($pem->status),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
