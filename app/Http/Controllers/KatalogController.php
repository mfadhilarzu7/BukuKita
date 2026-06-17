<?php

namespace App\Http\Controllers;

use App\Models\Buku; // <-- Pastikan model Buku di-import
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    // Tempelkan fungsi index di dalam class ini
    public function index(Request $request)
    {
        $bukus = Buku::when($request->search, fn($q, $s) =>
            $q->where('judul', 'like', "%$s%")
              ->orWhere('penulis', 'like', "%$s%")
              ->orWhere('isbn', 'like', "%$s%")
        )->paginate(12);

        return view('katalog.index', compact('bukus'));
    }
}