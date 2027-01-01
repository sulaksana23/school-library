<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class BookImportService
{
    public const COLUMNS = ['kode', 'judul', 'pengarang', 'penerbit', 'tahun', 'kategori', 'stok', 'deskripsi'];

    private const MAX_ROWS = 1000;

    /** Semua baris masuk atau tidak sama sekali. */
    public function import(UploadedFile $file): int
    {
        $rows = $this->rows($file);
        $existing = Book::query()->whereIn('code', array_column($rows, 'kode'))->pluck('code')->map(fn (string $code) => mb_strtolower($code))->flip();
        $seen = [];

        foreach ($rows as $line => $row) {
            $validator = Validator::make($row, [
                'kode' => ['required', 'string', 'max:100'],
                'judul' => ['required', 'string', 'max:255'],
                'pengarang' => ['nullable', 'string', 'max:255'],
                'penerbit' => ['nullable', 'string', 'max:255'],
                'tahun' => ['nullable', 'integer', 'min:1900', 'max:2100'],
                'kategori' => ['nullable', 'string', 'max:255'],
                'stok' => ['required', 'integer', 'min:0', 'max:100000'],
                'deskripsi' => ['nullable', 'string'],
            ]);
            if ($validator->fails()) {
                $column = array_key_first($validator->errors()->messages());
                $this->fail("Baris {$line}: kolom {$column} kosong atau tidak sesuai.");
            }
            $code = mb_strtolower($row['kode']);
            if (isset($existing[$code]) || isset($seen[$code])) {
                $this->fail("Baris {$line}: kode {$row['kode']} sudah dipakai.");
            }
            $seen[$code] = true;
        }

        DB::transaction(function () use ($rows): void {
            $categories = Category::query()->pluck('id', 'name')->mapWithKeys(fn (int $id, string $name) => [mb_strtolower($name) => $id])->all();
            foreach ($rows as $row) {
                $name = $row['kategori'];
                if ($name !== null) {
                    $categories[mb_strtolower($name)] ??= Category::query()->create(['name' => $name, 'is_active' => true])->id;
                }
                Book::query()->create([
                    'code' => $row['kode'], 'title' => $row['judul'], 'author' => $row['pengarang'], 'publisher' => $row['penerbit'],
                    'year' => $row['tahun'], 'category_id' => $name === null ? null : $categories[mb_strtolower($name)],
                    'stock' => (int) $row['stok'], 'description' => $row['deskripsi'],
                ]);
            }
        });

        return count($rows);
    }

    /** @return non-empty-array<int, array<string, ?string>> nomor baris => isi */
    private function rows(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'r');
        $first = preg_replace('/^\x{FEFF}/u', '', (string) fgets($handle)) ?? '';
        // Excel berbahasa Indonesia menyimpan CSV dengan titik koma.
        $separator = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
        $header = array_map(fn (?string $name) => mb_strtolower(trim((string) $name)), str_getcsv($first, $separator, escape: ''));
        $missing = array_diff(['kode', 'judul', 'stok'], $header);
        if ($missing !== []) {
            $this->fail('Kolom '.implode(', ', $missing).' tidak ada. Gunakan template yang disediakan.');
        }

        $rows = [];
        for ($line = 2; ($cells = fgetcsv($handle, null, $separator, escape: '')) !== false; $line++) {
            $cells = array_map(fn (?string $cell) => trim((string) $cell), $cells);
            if (implode('', $cells) === '') {
                continue;
            }
            if (! mb_check_encoding(implode('', $cells), 'UTF-8')) {
                $this->fail("Baris {$line}: simpan berkas sebagai CSV UTF-8.");
            }
            foreach (self::COLUMNS as $column) {
                $index = array_search($column, $header, true);
                $value = $index === false ? '' : ($cells[$index] ?? '');
                $rows[$line][$column] = $value === '' ? null : $value;
            }
            if (count($rows) > self::MAX_ROWS) {
                $this->fail('Maksimal '.self::MAX_ROWS.' buku dalam satu berkas.');
            }
        }
        fclose($handle);

        return $rows ?: $this->fail('Berkas tidak berisi buku.');
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['file' => $message]);
    }
}
