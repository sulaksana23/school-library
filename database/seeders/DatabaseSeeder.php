<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@perpus.test'],
            [
                'name' => 'Admin Perpus',
                'password' => 'password123',
                'role' => 'admin',
                'status_akun' => 'active',
                'is_approved' => true,
                'status' => 'active',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Demo',
                'password' => 'password123',
                'role' => 'admin',
                'status_akun' => 'active',
                'is_approved' => true,
                'status' => 'active',
            ],
        );

        $activeUser = User::query()->updateOrCreate(
            ['email' => 'user@perpus.test'],
            [
                'name' => 'User Aktif',
                'password' => 'password123',
                'role' => 'user',
                'status_akun' => 'active',
                'is_approved' => true,
                'status' => 'active',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'pending@perpus.test'],
            [
                'name' => 'User Pending',
                'password' => 'password123',
                'role' => 'user',
                'status_akun' => 'pending',
                'is_approved' => false,
                'status' => 'inactive',
            ],
        );

        $categoryNames = ['Novel', 'Teknologi', 'Sejarah', 'Sains', 'Komik'];

        $categories = collect($categoryNames)->map(function (string $name) {
            return Category::query()->updateOrCreate(
                ['name' => $name],
                [
                    'description' => 'Kategori '.$name,
                    'is_active' => true,
                ],
            );
        });

        if (Book::query()->count() < 15) {
            $books = [
                ['Laskar Pelangi', 'Andrea Hirata', 'Novel', 2005],
                ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Novel', 1980],
                ['Negeri 5 Menara', 'Ahmad Fuadi', 'Novel', 2009],
                ['Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Novel', 1982],
                ['Sitti Nurbaya', 'Marah Rusli', 'Novel', 1922],
                ['Clean Code', 'Robert C. Martin', 'Teknologi', 2008],
                ['The Pragmatic Programmer', 'Andrew Hunt', 'Teknologi', 1999],
                ['Grokking Algorithms', 'Aditya Bhargava', 'Teknologi', 2016],
                ['Sapiens', 'Yuval Noah Harari', 'Sejarah', 2011],
                ['Habis Gelap Terbitlah Terang', 'R.A. Kartini', 'Sejarah', 1911],
                ['Madilog', 'Tan Malaka', 'Sejarah', 1943],
                ['Cosmos', 'Carl Sagan', 'Sains', 1980],
                ['A Brief History of Time', 'Stephen Hawking', 'Sains', 1988],
                ['The Origin of Species', 'Charles Darwin', 'Sains', 1859],
                ['Silent Spring', 'Rachel Carson', 'Sains', 1962],
                ['Si Juki', 'Faza Meonk', 'Komik', 2011],
                ['Persepolis', 'Marjane Satrapi', 'Komik', 2000],
                ['Maus', 'Art Spiegelman', 'Komik', 1991],
                ['Panji Tengkorak', 'Hans Jaladara', 'Komik', 1968],
                ['Catatan Seorang Demonstran', 'Soe Hok Gie', 'Sejarah', 1983],
            ];
            foreach ($books as $index => [$title, $author, $category, $year]) {
                Book::query()->updateOrCreate(
                    ['code' => 'BK-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT)],
                    [
                        'title' => $title,
                        'author' => $author,
                        'year' => $year,
                        'stock' => $index % 7 === 6 ? 0 : $index % 4 + 1,
                        'category_id' => $categories->firstWhere('name', $category)->id,
                    ],
                );
            }
        }

        if (Borrowing::query()->count() === 0) {
            $sampleBorrowing = Borrowing::query()->create([
                'transaction_code' => 'TRX-'.now()->format('Ymd').'-0001',
                'user_id' => $activeUser->id,
                'borrow_date' => now()->toDateString(),
                'return_date' => now()->addDays(7)->toDateString(),
                'status' => 'pending',
                'notes' => 'Contoh pengajuan peminjaman dari seeder.',
            ]);

            $book = Book::query()->where('stock', '>', 0)->first();
            if ($book) {
                BorrowingDetail::query()->create([
                    'borrowing_id' => $sampleBorrowing->id,
                    'book_id' => $book->id,
                    'qty' => 1,
                ]);
            }
        }

        $this->call(SampleLoanSeeder::class);

        $admin->refresh();
    }
}
