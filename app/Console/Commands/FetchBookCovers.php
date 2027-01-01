<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class FetchBookCovers extends Command
{
    protected $signature = 'library:covers {--book= : ID satu buku saja}';

    protected $description = 'Mengambil sampul asli dari Open Library untuk buku yang belum punya gambar sampul';

    public function handle(): int
    {
        $books = Book::query()->where(fn ($query) => $query->whereNull('cover')->orWhere('cover', ''))
            ->when($this->option('book'), fn ($query, $id) => $query->whereKey($id))->orderBy('id')->get();
        $saved = 0;

        foreach ($books as $book) {
            try {
                $found = $this->fetch($book);
            } catch (Throwable $exception) {
                $this->error($book->title.': '.$exception->getMessage());

                continue;
            }
            $saved += (int) $found;
            $this->line(($found ? 'Tersimpan: ' : 'Tidak ditemukan: ').$book->title);
        }

        $this->info("{$saved} dari {$books->count()} sampul tersimpan.");

        return self::SUCCESS;
    }

    private function fetch(Book $book): bool
    {
        // Tanpa pengarang, judul yang sama bisa milik buku lain.
        $surname = Str::afterLast(trim((string) $book->author), ' ');
        if ($surname === '') {
            return false;
        }

        $title = $this->plain($book->title);
        $match = collect(Http::timeout(20)->retry(2, 1000)->withUserAgent('SchoolLibrary/1.0')
            ->get('https://openlibrary.org/search.json', ['q' => $book->title.' '.$surname, 'limit' => 20, 'fields' => 'title,author_name,cover_i'])
            ->json('docs') ?? [])
            ->filter(fn (array $item) => ! empty($item['cover_i'])
                && str_contains($this->plain($item['title']), $title)
                && str_contains($this->plain(implode(' ', $item['author_name'] ?? [])), $this->plain($surname)))
            ->sortBy(fn (array $item) => strlen($this->plain($item['title'])))
            ->first();
        if ($match === null) {
            return false;
        }

        $image = Http::timeout(30)->retry(2, 1000)->withUserAgent('SchoolLibrary/1.0')
            ->get('https://covers.openlibrary.org/b/id/'.(int) $match['cover_i'].'-L.jpg')->throw()->body();
        $info = @getimagesizefromstring($image);
        if ($info === false || $info[2] !== IMAGETYPE_JPEG || $info[0] < 100) {
            return false;
        }

        $path = 'books/'.Str::uuid().'.jpg';
        Storage::disk('public')->put($path, $image);

        return $book->update(['cover' => $path]);
    }

    private function plain(string $text): string
    {
        return trim(preg_replace('/[^a-z0-9]+/', ' ', Str::lower(Str::ascii($text))));
    }
}
