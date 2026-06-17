<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleBooksService
{
    public function fetchByISBN(string $isbn): ?array
    {
        $apiKey = config('services.google_books.key');

        try {
            $response = Http::withoutVerifying()->timeout(10)->get(
                'https://www.googleapis.com/books/v1/volumes',
                [
                    'q'   => 'isbn:' . $isbn,
                    'key' => $apiKey,
                ]
            );

            if ($response->failed()) {
                \Log::error("Google Books API request failed for ISBN {$isbn}. Status: " . $response->status() . " Response: " . $response->body());
                return null;
            }

            $items = $response->json('items');

            if (empty($items)) {
                \Log::info("Google Books API returned no items for ISBN {$isbn}. Response: " . $response->body());
                return null;
            }

            $info = $items[0]['volumeInfo'];

            return [
                'judul'         => $info['title'] ?? '',
                'penulis'       => implode(', ', $info['authors'] ?? []),
                'penerbit'      => $info['publisher'] ?? '',
                'tahun_terbit'  => isset($info['publishedDate']) ? substr($info['publishedDate'], 0, 4) : '',
                'deskripsi'     => $info['description'] ?? '',
                'cover_url'     => $info['imageLinks']['thumbnail'] ?? null,
            ];
        } catch (\Exception $e) {
            \Log::error("Google Books API exception for ISBN {$isbn}: " . $e->getMessage());
            return null;
        }
    }
}