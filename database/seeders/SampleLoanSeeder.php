<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Riwayat setahun supaya grafik dan laporan langsung bisa dilihat di data contoh. */
class SampleLoanSeeder extends Seeder
{
    public function run(): void
    {
        if (Borrowing::query()->whereIn('status', ['borrowed', 'returned'])->exists()) {
            return;
        }

        $members = collect(['user' => 'User Aktif', 'budi' => 'Budi Santoso', 'rina' => 'Rina Lestari', 'dimas' => 'Dimas Pratama'])
            ->map(fn (string $name, string $key) => User::query()->firstOrCreate(['email' => "{$key}@perpus.test"], [
                'name' => $name, 'password' => 'password123', 'role' => 'user',
                'status_akun' => 'active', 'is_approved' => true, 'status' => 'active',
            ]))->values();
        $books = Book::query()->orderBy('id')->limit(20)->get();
        if ($books->isEmpty()) {
            return;
        }

        mt_srand(2027); // hasilnya sama setiap kali dijalankan
        DB::transaction(function () use ($members, $books): void {
            $today = Borrowing::today();
            foreach (range(1, 160) as $number) {
                $borrowed = $today->copy()->subDays((int) round(345 - $number * 2.05) + mt_rand(0, 9));
                $late = $number % 9 === 0 ? mt_rand(1, 4) : 0;
                $returned = $borrowed->copy()->addDays($late ? 7 + $late : mt_rand(3, 7))->setTime(3, 0);
                // Buku di awal daftar lebih sering dipilih.
                $book = $books[(int) ($books->count() * (mt_rand(0, 999) / 1000) ** 1.6)];
                $this->loan($number, $members->random(), $book, [
                    'borrow_date' => $borrowed, 'return_date' => $borrowed->copy()->addDays(7), 'status' => 'returned',
                    'borrowed_at' => $borrowed, 'returned_at' => $returned, 'created_at' => $borrowed,
                    'fine_amount' => $late * config('library.fine_per_day'), 'fine_paid_at' => $late ? $returned : null,
                ]);
            }

            // Pinjaman yang masih berjalan: satu terlambat, dua belum.
            foreach ([[1, 10], [2, 4], [0, 5]] as $index => [$member, $daysAgo]) {
                $book = $books->where('stock', '>', 0)->values()[$index + 1] ?? null;
                if ($book === null) {
                    continue;
                }
                $borrowed = $today->copy()->subDays($daysAgo);
                $this->loan(161 + $index, $members[$member], $book, [
                    'borrow_date' => $borrowed, 'return_date' => $borrowed->copy()->addDays(7), 'status' => 'borrowed',
                    'borrowed_at' => $borrowed, 'created_at' => $borrowed,
                ]);
                $book->decrement('stock');
            }
        });
        mt_srand();
    }

    private function loan(int $number, User $member, Book $book, array $data): void
    {
        $loan = (new Borrowing)->forceFill(['transaction_code' => 'CONTOH-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT), 'user_id' => $member->id] + $data);
        $loan->save();
        $loan->details()->create(['book_id' => $book->id, 'qty' => 1]);
    }
}
