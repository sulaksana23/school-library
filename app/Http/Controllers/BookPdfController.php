<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookPdfController extends Controller
{
    /** Berkas ada di penyimpanan privat, jadi hanya akun aktif yang bisa membukanya. */
    public function __invoke(Book $book): StreamedResponse
    {
        abort_unless($book->pdf && Storage::disk('local')->exists($book->pdf), 404);

        return Storage::disk('local')->response($book->pdf, (Str::slug($book->title) ?: 'buku').'.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
