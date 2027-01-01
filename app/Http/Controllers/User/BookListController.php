<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookWait;
use App\Services\LoanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookListController extends Controller
{
    public function index(Request $request): View
    {
        return view('user.saved.index', [
            'books' => $request->user()->savedBooks()->withAvg('ratings', 'rating')->orderByPivot('created_at', 'desc')->paginate(24),
            'waits' => BookWait::query()->with('book')->where('user_id', $request->user()->id)->oldest()->get(),
        ]);
    }

    public function save(Request $request, Book $book): RedirectResponse
    {
        $request->user()->savedBooks()->syncWithoutDetaching([$book->id]);

        return back()->with('success', $book->title.' disimpan.');
    }

    public function unsave(Request $request, Book $book): RedirectResponse
    {
        $request->user()->savedBooks()->detach($book->id);

        return back()->with('success', $book->title.' dihapus dari buku tersimpan.');
    }

    public function wait(Request $request, Book $book, LoanService $loans): RedirectResponse
    {
        if ($book->stock > 0) {
            return back()->with('error', 'Buku ini sedang tersedia, jadi bisa langsung dipinjam.');
        }
        if ($loans->activeTitles($request->user())->contains($book->title)) {
            return back()->with('error', 'Buku ini sudah ada di pinjaman Anda.');
        }

        $wait = BookWait::query()->firstOrCreate(['user_id' => $request->user()->id, 'book_id' => $book->id]);
        // Pernah dikabari tetapi kehabisan lagi: masuk antrean dari belakang.
        if ($wait->notified_at !== null) {
            $wait->delete();
            BookWait::query()->create(['user_id' => $request->user()->id, 'book_id' => $book->id]);
        }

        return back()->with('success', 'Anda masuk antrean. Kami kabari saat bukunya tersedia.');
    }

    public function leave(Request $request, Book $book): RedirectResponse
    {
        BookWait::query()->where('user_id', $request->user()->id)->where('book_id', $book->id)->delete();

        return back()->with('success', 'Anda keluar dari antrean '.$book->title.'.');
    }
}
