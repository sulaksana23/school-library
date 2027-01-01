<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use App\Support\Barcode;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LibraryToolsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
        [$this->admin, $this->member] = array_map(fn (string $role) => User::factory()->create([
            'role' => $role, 'status_akun' => 'active', 'is_approved' => true, 'status' => 'active',
        ]), ['admin', 'user']);
    }

    public function test_pdf_needs_permission_and_only_active_accounts_can_read_it(): void
    {
        Storage::fake('local');
        $book = Book::factory()->create(['code' => 'BK-1', 'title' => 'Origin', 'stock' => 1]);
        $data = ['code' => 'BK-1', 'title' => 'Origin', 'stock' => 1];
        $pdf = fn () => UploadedFile::fake()->createWithContent('a.pdf', "%PDF-1.4\n%%EOF");

        // Berkas palsu Laravel menebak jenis dari nama, jadi yang ini harus berkas sungguhan.
        $path = tempnam(sys_get_temp_dir(), 'pdf');
        file_put_contents($path, '<html><body>bukan pdf</body></html>');
        $notPdf = new UploadedFile($path, 'a.pdf', 'application/pdf', null, true);

        $this->actingAs($this->admin)->put(route('admin.books.update', $book), $data + ['pdf' => $pdf()])->assertSessionHasErrors('pdf_allowed');
        $this->put(route('admin.books.update', $book), $data + ['pdf' => $notPdf, 'pdf_allowed' => 1])->assertSessionHasErrors('pdf');
        $this->assertNull($book->fresh()->pdf);

        $this->put(route('admin.books.update', $book), $data + ['pdf' => $pdf(), 'pdf_allowed' => 1])->assertSessionHasNoErrors();
        $path = $book->fresh()->pdf;
        Storage::disk('local')->assertExists($path);
        $this->put(route('admin.books.update', $book), $data)->assertSessionHasNoErrors();
        $this->assertSame($path, $book->fresh()->pdf);

        $this->actingAs($this->member)->get(route('user.books.show', $book))->assertSee('Baca PDF');
        $this->get(route('books.pdf', $book))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        auth()->logout();
        $this->get(route('books.pdf', $book))->assertRedirect(route('login'));

        $this->actingAs($this->admin)->put(route('admin.books.update', $book), $data + ['remove_pdf' => 1]);
        Storage::disk('local')->assertMissing($path);
        $this->get(route('books.pdf', $book))->assertNotFound();
    }

    public function test_saved_settings_change_the_loan_rules(): void
    {
        $settings = ['name' => 'Perpus SMP 1', 'loan_days' => 14, 'max_books' => 1, 'renewal_days' => 3, 'max_renewals' => 0, 'fine_per_day' => 500];
        $this->actingAs($this->member)->put(route('admin.settings.update'), $settings)->assertForbidden();
        $this->actingAs($this->admin)->put(route('admin.settings.update'), ['loan_days' => 0] + $settings)->assertSessionHasErrors('loan_days');
        $this->put(route('admin.settings.update'), $settings)->assertSessionHasNoErrors();
        $this->put(route('admin.settings.update'), $settings)->assertSessionHasNoErrors();
        $this->get(route('admin.settings.edit'))->assertOk()->assertSee('Perpus SMP 1');

        Book::factory()->create(['code' => 'BK-1', 'stock' => 1]);
        Book::factory()->create(['code' => 'BK-2', 'stock' => 1]);
        $this->post(route('admin.desk.lend'), ['member' => $this->member->id, 'code' => 'BK-1'])->assertSessionHasNoErrors();
        $this->assertSame(Borrowing::today()->addDays(14)->toDateString(), Borrowing::query()->sole()->return_date->toDateString());
        $this->post(route('admin.desk.lend'), ['member' => $this->member->id, 'code' => 'BK-2'])->assertSessionHasErrors('loan');
    }

    public function test_labels_show_a_barcode_for_each_copy(): void
    {
        Book::factory()->create(['code' => 'BK-0001', 'title' => 'Madilog']);
        $page = $this->actingAs($this->admin)->get(route('admin.books.labels', ['copies' => 3]))->assertOk();
        $this->assertSame(3, substr_count($page->getContent(), 'viewBox="0 0 '.(20 + 11 * 9 + 13).' 40"'));
        $this->assertNull(Barcode::svg('BUKU-é'));
    }

    public function test_first_admin_is_created_from_the_command_line(): void
    {
        $this->artisan('library:admin', ['email' => 'kepala@sekolah.test'])->expectsQuestion('Kata sandi, minimal 8 huruf', 'pendek')->assertFailed();
        $this->artisan('library:admin', ['email' => 'kepala@sekolah.test'])->expectsQuestion('Kata sandi, minimal 8 huruf', 'rahasia-kuat')->assertSuccessful();
        $this->post(route('login.attempt'), ['email' => 'kepala@sekolah.test', 'password' => 'rahasia-kuat'])->assertRedirect(route('admin.dashboard'));
    }
}
