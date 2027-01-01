<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Services\BookImportService;
use App\Services\WaitingList;
use App\Support\Csv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());

        $books = Book::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.books.index', compact('books', 'search'));
    }

    public function create(): View
    {
        return view('admin.books.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100', 'unique:books,code'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'max:2048'],
            ...$this->pdfRules(),
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('books', 'public');
        }

        Book::query()->create($this->withPdf($request, $validated));

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book): View
    {
        return view('admin.books.edit', [
            'book' => $book,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Book $book, WaitingList $waitingList): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100', 'unique:books,code,'.$book->id],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'max:2048'],
            ...$this->pdfRules(),
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }

            $validated['cover'] = $request->file('cover')->store('books', 'public');
        }

        $book->update($this->withPdf($request, $validated, $book));
        $waitingList->notify($book);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diupdate.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->borrowingDetails()->exists()) {
            return back()->with('error', 'Buku ini punya riwayat peminjaman sehingga tidak bisa dihapus. Ubah stoknya menjadi 0 bila tidak dipinjamkan lagi.');
        }

        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $pdf = $book->pdf;
        $book->delete();
        if ($pdf) {
            Storage::disk('local')->delete($pdf);
        }

        return back()->with('success', 'Buku berhasil dihapus.');
    }

    public function labels(Request $request): View
    {
        $search = trim($request->string('q')->toString());

        return view('admin.books.labels', [
            'search' => $search,
            'copies' => min(20, max(1, $request->integer('copies', 1))),
            'books' => Book::query()
                ->when($search !== '', fn ($query) => $query->whereAny(['title', 'author', 'code'], 'like', "%{$search}%"))
                ->orderBy('code')->paginate(60)->withQueryString(),
        ]);
    }

    /** Batas unggahan mengikuti server, paling besar 20 MB. */
    public static function pdfLimitKilobytes(): int
    {
        return (int) min(20480, UploadedFile::getMaxFilesize() / 1024);
    }

    private function pdfRules(): array
    {
        return [
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:'.self::pdfLimitKilobytes()],
            'pdf_allowed' => ['exclude_without:pdf', 'accepted'],
            'remove_pdf' => ['nullable', 'boolean'],
        ];
    }

    private function withPdf(Request $request, array $data, ?Book $book = null): array
    {
        unset($data['pdf'], $data['pdf_allowed'], $data['remove_pdf']);
        if ($request->hasFile('pdf') || $request->boolean('remove_pdf')) {
            if ($book?->pdf) {
                Storage::disk('local')->delete($book->pdf);
            }
            $data['pdf'] = $request->hasFile('pdf') ? $request->file('pdf')->store('book-pdfs', 'local') : null;
        }

        return $data;
    }

    public function import(Request $request, BookImportService $importer): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'max:2048', 'mimes:csv,txt']]);

        return redirect()->route('admin.books.index')->with('success', $importer->import($request->file('file')).' buku berhasil diimpor.');
    }

    public function importTemplate(): StreamedResponse
    {
        return Csv::download('template-buku.csv', BookImportService::COLUMNS, [
            ['BK-1001', 'Contoh Judul', 'Nama Pengarang', 'Nama Penerbit', 2020, 'Novel', 3, 'Ringkasan singkat'],
        ]);
    }

    public function export(): StreamedResponse
    {
        return Csv::download('buku.csv', BookImportService::COLUMNS, Book::query()->with('category')->orderBy('id')->lazy()->map(fn (Book $book) => [
            $book->code, $book->title, $book->author, $book->publisher, $book->year, $book->category?->name, $book->stock, $book->description,
        ]));
    }
}
