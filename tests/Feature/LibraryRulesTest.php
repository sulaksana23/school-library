<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Rating;
use App\Models\User;
use App\Notifications\LoanReminder;
use App\Services\LoanStatistics;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LibraryRulesTest extends TestCase
{
    use RefreshDatabase;

    private User $member;

    private User $admin;

    private Book $book;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
        $this->member = $this->account('user');
        $this->admin = $this->account('admin');
        $this->book = Book::factory()->create(['title' => 'Laskar Pelangi', 'stock' => 2]);
    }

    private function account(string $role): User
    {
        return User::factory()->create(['role' => $role, 'status_akun' => 'active', 'is_approved' => true, 'status' => 'active']);
    }

    private function loan(array $data = [], ?Book $book = null): Borrowing
    {
        $loan = Borrowing::query()->create([
            'transaction_code' => 'TRX-'.fake()->unique()->numerify('########'), 'user_id' => $this->member->id,
            'borrow_date' => Borrowing::today()->subDays(7), 'return_date' => Borrowing::today(), 'status' => 'borrowed', ...$data,
        ]);
        $loan->details()->create(['book_id' => ($book ?? $this->book)->id, 'qty' => 1]);

        return $loan;
    }

    public function test_loan_period_starts_at_handover_and_a_repeated_click_changes_stock_once(): void
    {
        $loan = $this->loan(['status' => 'approved', 'borrow_date' => '2026-01-01', 'return_date' => '2026-01-08']);
        $this->actingAs($this->admin)->post(route('admin.loan_requests.mark_borrowed', $loan))->assertSessionHasNoErrors();
        $this->assertSame(Borrowing::today()->addDays(7)->toDateString(), $loan->fresh()->return_date->toDateString());
        $this->post(route('admin.loan_requests.mark_borrowed', $loan))->assertSessionHasErrors('loan');
        $this->assertSame(1, $this->book->fresh()->stock);

        $this->post(route('admin.loan_requests.mark_returned', $loan))->assertSessionHasNoErrors();
        $this->post(route('admin.loan_requests.mark_returned', $loan))->assertSessionHasErrors('loan');
        $this->assertSame(2, $this->book->fresh()->stock);
        $this->assertSame(0, $loan->fresh()->fine_amount);
    }

    public function test_late_return_creates_a_fine_that_blocks_new_loans_until_paid(): void
    {
        $loan = $this->loan(['return_date' => Borrowing::today()->subDays(3)]);
        $other = Book::factory()->create(['stock' => 1]);
        $this->actingAs($this->member)->post(route('user.loans.store'), ['book_ids' => [$other->id]])->assertSessionHasErrors('loan');

        $this->actingAs($this->admin)->post(route('admin.loan_requests.mark_returned', $loan));
        $this->assertSame(3000, $loan->fresh()->fine_amount);
        $this->actingAs($this->member)->get(route('user.dashboard'))->assertSee('Rp 3.000');
        $this->post(route('user.loans.store'), ['book_ids' => [$other->id]])->assertSessionHasErrors('loan');
        $this->post(route('admin.loan_requests.pay_fine', $loan))->assertForbidden();

        $this->actingAs($this->admin)->post(route('admin.loan_requests.pay_fine', $loan))->assertSessionHasNoErrors();
        $this->post(route('admin.loan_requests.pay_fine', $loan))->assertSessionHasErrors('loan');
        $this->actingAs($this->member)->post(route('user.loans.store'), ['book_ids' => [$other->id]])->assertSessionHasNoErrors();
    }

    public function test_due_date_follows_the_library_time_zone(): void
    {
        $loan = $this->loan(['return_date' => '2027-01-10']);
        $this->travelTo('2027-01-10 16:30:00');
        $this->assertSame(0, $loan->lateDays());
        $this->travelTo('2027-01-10 17:30:00'); // 11 Januari di Jakarta
        $this->assertSame(1, $loan->lateDays());
    }

    public function test_member_renews_once_and_never_when_late(): void
    {
        $loan = $this->loan();
        $this->actingAs($this->account('user'))->post(route('user.loans.renew', $loan))->assertForbidden();
        $this->actingAs($this->member)->post(route('user.loans.renew', $loan))->assertSessionHasNoErrors();
        $this->assertSame(Borrowing::today()->addDays(7)->toDateString(), $loan->fresh()->return_date->toDateString());
        $this->post(route('user.loans.renew', $loan))->assertSessionHasErrors('loan');

        $late = $this->loan(['return_date' => Borrowing::today()->subDay()]);
        $this->post(route('user.loans.renew', $late))->assertSessionHasErrors('loan');
    }

    public function test_member_cannot_mark_a_book_as_returned(): void
    {
        $loan = $this->loan();
        $this->actingAs($this->member)->post("/user/loans/{$loan->id}/return")->assertNotFound();
        $this->post(route('admin.loan_requests.mark_returned', $loan))->assertForbidden();
        $this->assertSame('borrowed', $loan->fresh()->status);
    }

    public function test_borrowing_limit_counts_active_books(): void
    {
        config(['library.max_books' => 2]);
        $this->loan(['status' => 'pending']);
        $books = Book::factory()->count(2)->create(['stock' => 1]);
        $this->actingAs($this->member)->post(route('user.loans.store'), ['book_ids' => $books->pluck('id')->all()])->assertSessionHasErrors('loan');
        $this->post(route('user.loans.store'), ['book_ids' => [$books[0]->id]])->assertSessionHasNoErrors();
    }

    public function test_only_members_who_returned_a_book_can_review_it(): void
    {
        $this->actingAs($this->member)->post(route('user.books.review', $this->book), ['rating' => 5])->assertForbidden();
        $this->loan(['status' => 'returned']);
        $this->post(route('user.books.review', $this->book), ['rating' => 6])->assertSessionHasErrors('rating');
        $this->post(route('user.books.review', $this->book), ['rating' => 5, 'review' => 'Seru']);
        $this->post(route('user.books.review', $this->book), ['rating' => 4, 'review' => '<b>Bagus</b>'])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('ratings', 1);
        $this->get(route('user.books.show', $this->book))->assertOk()->assertSee('Ubah ulasan Anda');
        $this->get(route('landing.books.show', $this->book))->assertSee('<b>Bagus</b>')->assertDontSee('<b>Bagus</b>', false);

        $this->delete(route('admin.reviews.destroy', Rating::query()->sole()))->assertForbidden();
        $this->actingAs($this->admin)->get(route('admin.reviews.index'))->assertOk();
        $this->delete(route('admin.reviews.destroy', Rating::query()->sole()));
        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_report_and_export_cover_the_selected_period(): void
    {
        $this->member->update(['name' => '=HYPERLINK("x")']);
        $this->loan(['borrow_date' => '2026-12-10', 'return_date' => '2026-12-17', 'status' => 'returned', 'returned_at' => now()]);
        $this->loan(['borrow_date' => '2026-11-01', 'return_date' => '2026-11-08', 'status' => 'returned', 'returned_at' => now()], Book::factory()->create(['title' => 'Bulan lain']));
        $period = ['from' => '2026-12-01', 'to' => '2026-12-31'];

        $this->actingAs($this->member)->get(route('admin.reports.index'))->assertForbidden();
        $this->actingAs($this->admin)->get(route('admin.reports.index', $period))->assertOk()->assertSee('Laskar Pelangi')->assertDontSee('Bulan lain');
        $this->get(route('admin.reports.index'))->assertOk();
        $csv = $this->get(route('admin.reports.export', $period))->assertOk()->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString('Bulan lain', $csv);
    }

    public function test_book_import_is_all_or_nothing(): void
    {
        $send = fn (string $csv) => $this->actingAs($this->admin)->post(route('admin.books.import'), ['file' => UploadedFile::fake()->createWithContent('buku.csv', $csv)]);
        $send("kode,judul,stok\nA-1,Satu,2\nA-2,Dua,banyak\n")->assertSessionHasErrors(['file' => 'Baris 3: kolom stok kosong atau tidak sesuai.']);
        $send("kode,judul,stok\nA-1,Satu,2\na-1,Dua,1\n")->assertSessionHasErrors('file');
        $send("kode,judul,stok\n{$this->book->code},Satu,2\n")->assertSessionHasErrors('file');
        $send("judul,stok\nSatu,2\n")->assertSessionHasErrors('file');
        $this->assertDatabaseCount('books', 1);

        $send("\u{FEFF}kode;judul;kategori;stok\nA-1;Satu;Puisi;2\nA-2;Dua;puisi;0\n")->assertSessionHasNoErrors();
        $this->assertDatabaseCount('books', 3);
        $this->assertDatabaseHas('categories', ['name' => 'Puisi']);
        $this->assertDatabaseCount('categories', 2);

        $template = $this->get(route('admin.books.import_template'))->streamedContent();
        $send($template)->assertSessionHasNoErrors();
        $this->assertStringContainsString('BK-1001', $this->get(route('admin.books.export'))->streamedContent());
    }

    public function test_a_book_can_be_saved_without_an_author(): void
    {
        $this->actingAs($this->admin)->post(route('admin.books.store'), ['code' => 'X-1', 'title' => 'Tanpa pengarang', 'stock' => 1])->assertRedirect(route('admin.books.index'));
        $this->assertDatabaseHas('books', ['code' => 'X-1', 'author' => null]);
    }

    public function test_catalogue_shows_the_category_and_average_rating(): void
    {
        foreach ([5, 4] as $rating) {
            Rating::query()->create(['member_id' => $this->account('user')->id, 'book_id' => $this->book->id, 'rating' => $rating]);
        }
        $this->get(route('home'))->assertOk()->assertSee('4,5 dari 5')->assertSee($this->book->category->name);
        $this->actingAs($this->admin)->get(route('admin.books.index'))->assertSee($this->book->category->name);
    }

    public function test_books_and_members_with_loan_history_are_kept(): void
    {
        $this->loan(['status' => 'returned']);
        $this->actingAs($this->admin)->delete(route('admin.books.destroy', $this->book))->assertSessionHas('error');
        $this->delete(route('admin.users.destroy', $this->member))->assertSessionHas('error');
        $this->assertModelExists($this->book);
        $this->assertModelExists($this->member);
        $this->assertDatabaseCount('borrowings', 1);
    }

    public function test_reminders_go_to_loans_due_tomorrow_and_to_late_ones(): void
    {
        Notification::fake();
        $this->loan(['return_date' => Borrowing::today()->addDay()]);
        $this->loan(['return_date' => Borrowing::today()->subDays(3)]);
        $this->loan(['return_date' => Borrowing::today()->addDays(4)]);
        $this->loan(['return_date' => Borrowing::today()->addDay(), 'status' => 'returned']);
        $this->artisan('library:remind')->assertSuccessful();
        Notification::assertSentToTimes($this->member, LoanReminder::class, 2);
        $this->assertStringContainsString('Laskar Pelangi', (string) (new LoanReminder(Borrowing::query()->first()))->toMail($this->member)->render());
    }

    public function test_login_attempts_are_limited_per_account(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post(route('login.attempt'), ['email' => 'a@perpus.test', 'password' => 'salah'])->assertRedirect();
        }
        $this->post(route('login.attempt'), ['email' => 'a@perpus.test', 'password' => 'salah'])->assertTooManyRequests();
        $this->post(route('login.attempt'), ['email' => $this->member->email, 'password' => 'password'])->assertRedirect(route('user.dashboard'));
    }

    public function test_statistics_count_handed_over_books_and_fill_empty_periods(): void
    {
        $this->travelTo('2027-01-15 05:00:00');
        $this->loan(['borrow_date' => '2026-12-31', 'status' => 'returned']);
        $this->loan(['borrow_date' => '2027-01-10']);
        $this->loan(['borrow_date' => '2027-01-10', 'status' => 'pending']);

        $statistics = app(LoanStatistics::class);
        $months = $statistics->trend(Carbon::parse('2026-02-01'), Carbon::parse('2027-01-15'));
        $this->assertCount(12, $months);
        $this->assertSame([0, 1, 1], $months->pluck('value')->slice(-3)->values()->all());
        $days = $statistics->trend(Carbon::parse('2027-01-09'), Carbon::parse('2027-01-11'));
        $this->assertSame([0, 1, 0], $days->pluck('value')->all());
        $this->assertSame(2, $statistics->categories(Carbon::parse('2026-02-01'), Carbon::parse('2027-01-15'))->sole()['value']);

        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Januari 2027');
    }

    public function test_member_resets_a_forgotten_password(): void
    {
        Notification::fake();
        $this->post(route('password.email'), ['email' => 'tidak-ada@perpus.test'])->assertSessionHas('success');
        Notification::assertNothingSent();
        $this->post(route('password.email'), ['email' => $this->member->email])->assertSessionHas('success');
        $token = '';
        Notification::assertSentTo($this->member, ResetPassword::class, function (ResetPassword $mail) use (&$token) {
            $token = $mail->token;

            return str_contains((string) $mail->toMail($this->member)->render(), 'Buat kata sandi baru');
        });
        $new = ['email' => $this->member->email, 'password' => 'sandi-baru-1', 'password_confirmation' => 'sandi-baru-1'];
        $this->get(route('password.reset', $token))->assertOk();
        $this->post(route('password.update'), $new + ['token' => 'salah'])->assertSessionHasErrors('email');
        $this->post(route('password.update'), $new + ['token' => $token])->assertRedirect(route('login'));
        $this->post(route('login.attempt'), ['email' => $this->member->email, 'password' => 'sandi-baru-1'])->assertRedirect(route('user.dashboard'));
    }

    public function test_messages_and_error_pages_are_in_indonesian(): void
    {
        $this->post(route('register.store'), [])->assertSessionHasErrors(['name' => 'Nama wajib diisi.']);
        $this->get('/tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }

    public function test_sample_data_fills_the_charts_once(): void
    {
        $this->seed();
        $count = Borrowing::query()->count();
        $this->seed();
        $this->assertSame($count, Borrowing::query()->count());
        $this->assertSame(0, Borrowing::query()->whereDate('borrow_date', '>', Borrowing::today())->orWhereDate('returned_at', '>', Borrowing::today())->count());
        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk()->assertDontSee('Tidak ada peminjaman');
    }
}
