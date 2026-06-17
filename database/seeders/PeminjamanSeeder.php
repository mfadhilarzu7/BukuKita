<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Denda;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Admin User (Petugas)
        $admin = User::updateOrCreate(
            ['email' => 'admin@buku.com'],
            [
                'name' => 'Admin BukuKita',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'nim' => null,
            ]
        );

        // 2. Create Specific Student Users
        $studentsData = [
            ['name' => 'Rina Safitri', 'email' => 'rina@buku.com', 'nim' => '12345001'],
            ['name' => 'Budi Santoso', 'email' => 'budi@buku.com', 'nim' => '12345002'],
            ['name' => 'Dina Kurnia', 'email' => 'dina@buku.com', 'nim' => '12345003'],
            ['name' => 'Hendra P.', 'email' => 'hendra@buku.com', 'nim' => '12345004'],
            ['name' => 'Siti Rahma', 'email' => 'siti@buku.com', 'nim' => '12345005'],
            ['name' => 'Bambang Pamungkas', 'email' => 'mhs1@buku.com', 'nim' => '23000101'],
            ['name' => 'Susi Susanti', 'email' => 'mhs2@buku.com', 'nim' => '23000102'],
            ['name' => 'Taufik Hidayat', 'email' => 'mhs3@buku.com', 'nim' => '23000103'],
        ];

        $students = [];
        foreach ($studentsData as $student) {
            $students[$student['name']] = User::updateOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => Hash::make('password'),
                    'role' => 'mahasiswa',
                    'nim' => $student['nim'],
                ]
            );
        }

        // Create additional random students to match the subtext "dari 320 mahasiswa"
        // Let's create some dummy users in a loop so they exist in User count
        for ($i = 6; $i <= 320; $i++) {
            User::create([
                'name' => "Mahasiswa Dummy $i",
                'email' => "mahasiswa$i@buku.com",
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
                'nim' => '12345' . str_pad($i, 3, '0', STR_PAD_LEFT),
            ]);
        }

        // 3. Create Books
        $booksData = [
            [
                'isbn' => '9786026232779',
                'judul' => 'Algoritma & Pemrograman',
                'penulis' => 'Rinaldi Munir',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2020,
                'deskripsi' => 'Buku teks mengenai algoritma dan pemrograman komputer.',
                'cover_url' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?q=80&w=200&auto=format&fit=crop',
                'stok' => 250, // stock distribution to total 1,248
            ],
            [
                'isbn' => '9786021514436',
                'judul' => 'Basis Data Lanjutan',
                'penulis' => 'Fathansyah',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2018,
                'deskripsi' => 'Mempelajari konsep basis data tingkat lanjut, SQL, dan optimasi query.',
                'cover_url' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?q=80&w=200&auto=format&fit=crop',
                'stok' => 200,
            ],
            [
                'isbn' => '9780132126953',
                'judul' => 'Jaringan Komputer',
                'penulis' => 'Andrew Tanenbaum',
                'penerbit' => 'Pearson',
                'tahun_terbit' => 2015,
                'deskripsi' => 'Panduan komprehensif tentang protokol jaringan dan arsitektur internet.',
                'cover_url' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=200&auto=format&fit=crop',
                'stok' => 150,
            ],
            [
                'isbn' => '9789790757271',
                'judul' => 'Kalkulus Teknik',
                'penulis' => 'K.A. Stroud',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2013,
                'deskripsi' => 'Kalkulus untuk mahasiswa teknik dan sains.',
                'cover_url' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?q=80&w=200&auto=format&fit=crop',
                'stok' => 120,
            ],
            [
                'isbn' => '9780133591620',
                'judul' => 'Sistem Operasi',
                'penulis' => 'Andrew Tanenbaum',
                'penerbit' => 'Pearson',
                'tahun_terbit' => 2016,
                'deskripsi' => 'Prinsip-prinsip desain dan implementasi sistem operasi modern.',
                'cover_url' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=200&auto=format&fit=crop',
                'stok' => 128,
            ],
        ];

        // Let's seed extra books to get exactly 1,248 total stock
        // Current sum of stock: 250 + 200 + 150 + 120 + 128 = 848.
        // We need 400 more stock. We can add 8 more book titles with 50 stock each.
        $extraBooks = [
            ['isbn' => '9786026232001', 'judul' => 'Pemrograman Web dengan Laravel', 'penulis' => 'Taylor Otwell', 'penerbit' => 'O\'Reilly', 'tahun' => 2022],
            ['isbn' => '9786026232002', 'judul' => 'Desain Pola OOP', 'penulis' => 'Erich Gamma', 'penerbit' => 'Addison-Wesley', 'tahun' => 2019],
            ['isbn' => '9786026232003', 'judul' => 'Kecerdasan Buatan Modern', 'penulis' => 'Stuart Russell', 'penerbit' => 'Prentice Hall', 'tahun' => 2021],
            ['isbn' => '9786026232004', 'judul' => 'Struktur Data & Analisis Algoritma', 'penulis' => 'Mark Allen Weiss', 'penerbit' => 'Pearson', 'tahun' => 2018],
            ['isbn' => '9786026232005', 'judul' => 'Arsitektur Komputer', 'penulis' => 'David Patterson', 'penerbit' => 'Morgan Kaufmann', 'tahun' => 2020],
            ['isbn' => '9786026232006', 'judul' => 'Keamanan Sistem Informasi', 'penulis' => 'William Stallings', 'penerbit' => 'Pearson', 'tahun' => 2017],
            ['isbn' => '9786026232007', 'judul' => 'Interaksi Manusia dan Komputer', 'penulis' => 'Alan Dix', 'penerbit' => 'Prentice Hall', 'tahun' => 2019],
            ['isbn' => '9786026232008', 'judul' => 'Rekayasa Perangkat Lunak', 'penulis' => 'Roger Pressman', 'penerbit' => 'McGraw-Hill', 'tahun' => 2021],
        ];

        foreach ($extraBooks as $book) {
            $booksData[] = [
                'isbn' => $book['isbn'],
                'judul' => $book['judul'],
                'penulis' => $book['penulis'],
                'penerbit' => $book['penerbit'],
                'tahun_terbit' => $book['tahun'],
                'deskripsi' => 'Buku referensi lengkap untuk bidang komputer dan teknologi informasi.',
                'cover_url' => 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=200&auto=format&fit=crop',
                'stok' => 50,
            ];
        }

        $books = [];
        foreach ($booksData as $b) {
            $books[$b['judul']] = Buku::updateOrCreate(
                ['isbn' => $b['isbn']],
                $b
            );
        }

        // 4. Create Peminjaman Records matching the mockup
        // Mockup Transactions:
        // - Rina Safitri | Algoritma & Pemrograman | 08 Jun 2026 | Aktif
        // - Budi Santoso | Basis Data Lanjutan | 01 Jun 2026 | Terlambat
        // - Dina Kurnia | Jaringan Komputer | 10 Jun 2026 | Aktif
        // - Hendra P. | Kalkulus Teknik | 05 Jun 2026 | Hampir jatuh (due today/tomorrow relative to June 13, let's say due on June 15, but we can display the date as June 15 or let it be June 5. Wait, let's set it to 2026-06-14 so it triggers Hampir jatuh, or let the date be June 14)
        // - Siti Rahma | Sistem Operasi | 03 Jun 2026 | Terlambat

        $mockupPeminjamans = [
            [
                'user' => $students['Rina Safitri'],
                'buku' => $books['Algoritma & Pemrograman'],
                'status' => 'dipinjam',
                'tanggal_pinjam' => Carbon::create(2026, 6, 1),
                'tanggal_kembali_rencana' => Carbon::create(2026, 6, 20), // in the future, so it is Aktif
                'tanggal_kembali_aktual' => null,
            ],
            [
                'user' => $students['Budi Santoso'],
                'buku' => $books['Basis Data Lanjutan'],
                'status' => 'terlambat',
                'tanggal_pinjam' => Carbon::create(2026, 5, 20),
                'tanggal_kembali_rencana' => Carbon::create(2026, 6, 1), // in the past, no return date, so Terlambat
                'tanggal_kembali_aktual' => null,
                'fine' => 15000,
            ],
            [
                'user' => $students['Dina Kurnia'],
                'buku' => $books['Jaringan Komputer'],
                'status' => 'dipinjam',
                'tanggal_pinjam' => Carbon::create(2026, 6, 3),
                'tanggal_kembali_rencana' => Carbon::create(2026, 6, 17), // in the future, so Aktif
                'tanggal_kembali_aktual' => null,
            ],
            [
                'user' => $students['Hendra P.'],
                'buku' => $books['Kalkulus Teknik'],
                'status' => 'dipinjam',
                'tanggal_pinjam' => Carbon::create(2026, 6, 5),
                'tanggal_kembali_rencana' => Carbon::create(2026, 6, 14), // due tomorrow (June 14, 2026), so Hampir jatuh
                'tanggal_kembali_aktual' => null,
            ],
            [
                'user' => $students['Siti Rahma'],
                'buku' => $books['Sistem Operasi'],
                'status' => 'terlambat',
                'tanggal_pinjam' => Carbon::create(2026, 5, 20),
                'tanggal_kembali_rencana' => Carbon::create(2026, 6, 3), // in the past, Terlambat
                'tanggal_kembali_aktual' => null,
                'fine' => 25000,
            ],
            [
                'user' => $students['Bambang Pamungkas'],
                'buku' => $books['Algoritma & Pemrograman'],
                'status' => 'dipinjam',
                'tanggal_pinjam' => Carbon::today()->subDays(3),
                'tanggal_kembali_rencana' => Carbon::today()->addDays(7),
                'tanggal_kembali_aktual' => null,
            ],
            [
                'user' => $students['Susi Susanti'],
                'buku' => $books['Basis Data Lanjutan'],
                'status' => 'terlambat',
                'tanggal_pinjam' => Carbon::today()->subDays(15),
                'tanggal_kembali_rencana' => Carbon::today()->subDays(5),
                'tanggal_kembali_aktual' => null,
                'fine' => 25000,
            ],
            [
                'user' => $students['Taufik Hidayat'],
                'buku' => $books['Jaringan Komputer'],
                'status' => 'dikembalikan',
                'tanggal_pinjam' => Carbon::today()->subDays(10),
                'tanggal_kembali_rencana' => Carbon::today()->subDays(3),
                'tanggal_kembali_aktual' => Carbon::today()->subDays(3),
            ],
        ];

        foreach ($mockupPeminjamans as $mp) {
            $pem = Peminjaman::create([
                'user_id' => $mp['user']->id,
                'buku_id' => $mp['buku']->id,
                'status' => $mp['status'],
                'tanggal_pinjam' => $mp['tanggal_pinjam'],
                'tanggal_kembali_rencana' => $mp['tanggal_kembali_rencana'],
                'tanggal_kembali_aktual' => $mp['tanggal_kembali_aktual'],
            ]);

            if (isset($mp['fine'])) {
                Denda::create([
                    'peminjaman_id' => $pem->id,
                    'hari_terlambat' => $mp['tanggal_kembali_rencana']->diffInDays(Carbon::today()),
                    'total_denda' => $mp['fine'],
                    'status_bayar' => 'belum',
                ]);
            }
        }

        // Add additional borrowings to reach the total statistics:
        // - "Dipinjam: 84". We need 84 - 3 (Rina, Dina, Hendra) = 81 active borrowings.
        // - "Terlambat: 17". We need 17 - 2 (Budi, Siti) = 15 terlambat borrowings.
        // Let's seed random student borrowings:
        $allMahasiswa = User::where('role', 'mahasiswa')
            ->whereNotIn('name', ['Rina Safitri', 'Budi Santoso', 'Dina Kurnia', 'Hendra P.', 'Siti Rahma'])
            ->get();
        $allBukuModels = Buku::all();

        // Seed remaining 15 Terlambat borrowings
        for ($i = 0; $i < 15; $i++) {
            $user = $allMahasiswa->random();
            $buku = $allBukuModels->random();
            $rencana = Carbon::today()->subDays(rand(5, 20));
            $pem = Peminjaman::create([
                'user_id' => $user->id,
                'buku_id' => $buku->id,
                'status' => 'terlambat',
                'tanggal_pinjam' => $rencana->copy()->subDays(7),
                'tanggal_kembali_rencana' => $rencana,
                'tanggal_kembali_aktual' => null,
            ]);

            // Add some fines. We need the sum of unpaid fines to be Rp 85,000.
            // Budi has 15,000, Siti has 25,000. Sum = 40,000.
            // We need 45,000 more. Let's make the first 3 extra terlambat have Rp 15,000 fine each.
            if ($i < 3) {
                Denda::create([
                    'peminjaman_id' => $pem->id,
                    'hari_terlambat' => $rencana->diffInDays(Carbon::today()),
                    'total_denda' => 15000,
                    'status_bayar' => 'belum',
                ]);
            }
        }

        // Seed remaining 81 Active (dipinjam) borrowings
        for ($i = 0; $i < 81; $i++) {
            $user = $allMahasiswa->random();
            $buku = $allBukuModels->random();
            Peminjaman::create([
                'user_id' => $user->id,
                'buku_id' => $buku->id,
                'status' => 'dipinjam',
                'tanggal_pinjam' => Carbon::today()->subDays(rand(1, 5)),
                'tanggal_kembali_rencana' => Carbon::today()->addDays(rand(3, 10)),
                'tanggal_kembali_aktual' => null,
            ]);
        }

        // 5. Popular Books Borrows Simulation
        // We want:
        // - Algoritma & Pemrograman: 23x dipinjam
        // - Basis Data Lanjutan: 18x dipinjam
        // - Jaringan Komputer: 14x dipinjam
        // Since we already have some borrowings, let's delete random ones of these books if they exist, or just seed exact completed (dikembalikan) borrowings for these specific books so their counts reach the target!
        // First, count current borrowings of these books:
        $booksToSimulate = [
            ['model' => $books['Algoritma & Pemrograman'], 'target' => 23],
            ['model' => $books['Basis Data Lanjutan'], 'target' => 18],
            ['model' => $books['Jaringan Komputer'], 'target' => 14],
        ];

        foreach ($booksToSimulate as $bts) {
            $currentCount = Peminjaman::where('buku_id', $bts['model']->id)->count();
            $needed = $bts['target'] - $currentCount;

            for ($k = 0; $k < $needed; $k++) {
                Peminjaman::create([
                    'user_id' => $allMahasiswa->random()->id,
                    'buku_id' => $bts['model']->id,
                    'status' => 'dikembalikan',
                    'tanggal_pinjam' => Carbon::today()->subDays(30 + $k),
                    'tanggal_kembali_rencana' => Carbon::today()->subDays(23 + $k),
                    'tanggal_kembali_aktual' => Carbon::today()->subDays(23 + $k),
                ]);
            }
        }
    }
}