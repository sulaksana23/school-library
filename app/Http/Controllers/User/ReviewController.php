<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** Satu anggota satu ulasan per buku; mengirim lagi memperbarui yang lama. */
    public function store(Request $request, Book $book): RedirectResponse
    {
        abort_unless($book->wasReturnedBy($request->user()), 403, 'Ulasan hanya untuk buku yang pernah Anda pinjam dan kembalikan.');
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ]);

        Rating::query()->updateOrCreate(['member_id' => $request->user()->id, 'book_id' => $book->id], ['rating' => $data['rating'], 'review' => $data['review'] ?? null]);

        return back()->with('success', 'Terima kasih, ulasan Anda tersimpan.');
    }
}
