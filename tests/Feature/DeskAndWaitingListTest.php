<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookWait;
use App\Models\Borrowing;
use App\Models\User;
use App\Notifications\BookAvailable;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DeskAndWaitingListTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
        $this->admin = $this->account('admin');
        $this->member = $this->account('user');
    }

    private function account(string $role): User
    {
        return User::factory()->create(['role' => $role, 'status_akun' => 'active', 'is_approved' => true, 'status' => 'active']);
    }

    public function test_staff_lend_and_take_back_a_book_at_the_desk(): void
    {
        $book = Book::factory()->create(['code' => 'BK-77', 'stock' => 1]);
        $this->actingAs($this->admin)->post(route('admin.desk.lend'), ['member' => $this->member->id, 'code' => 'BK-77'])
            ->assertRedirect(route('admin.desk.index', ['member' => $this->member->id]));
        $loan = Borrowing::query()->sole();
        $this->assertSame(['borrowed', $this->admin->id], [$loan->status, $loan->approved_by]);
        $this->assertSame(0, $book->fresh()->stock);

        $other = $this->account('user');
        $this->post(route('admin.desk.lend'), ['member' => $other->id, 'code' => 'BK-77'])->assertSessionHasErrors('loan');
        $this->post(route('admin.desk.lend'), ['member' => $other->id, 'code' => 'SALAH'])->assertSessionHasErrors('code');
        $this->assertSame(1, Borrowing::query()->count());

        $this->get(route('admin.desk.index', ['q' => 'BK-77']))->assertOk()->assertSee($loan->transaction_code)->assertSee('Terima kembali');
        $this->get(route('admin.desk.index', ['member' => $this->member->id]))->assertOk()->assertSee($book->title);
    }

    public function test_desk_follows_the_fine_rule_and_is_closed_to_members(): void
    {
        $book = Book::factory()->create(['code' => 'BK-78', 'stock' => 3]);
        Borrowing::query()->create(['transaction_code' => 'TRX-DENDA', 'user_id' => $this->member->id, 'borrow_date' => '2026-01-01', 'return_date' => '2026-01-08', 'status' => 'returned', 'fine_amount' => 2000]);
        $this->actingAs($this->admin)->post(route('admin.desk.lend'), ['member' => $this->member->id, 'code' => 'BK-78'])->assertSessionHasErrors('loan');
        $this->assertSame(3, $book->fresh()->stock);

        $this->actingAs($this->member)->get(route('admin.desk.index'))->assertForbidden();
    }

    public function test_returned_book_is_offered_to_the_first_member_in_line(): void
    {
        Notification::fake();
        $book = Book::factory()->create(['code' => 'BK-79', 'stock' => 1]);
        [$first, $second] = [$this->account('user'), $this->account('user')];
        $this->actingAs($first)->post(route('user.books.wait', $book))->assertSessionHas('error');

        $this->actingAs($this->admin)->post(route('admin.desk.lend'), ['member' => $this->member->id, 'code' => 'BK-79']);
        $this->actingAs($this->member)->post(route('user.books.wait', $book))->assertSessionHas('error');
        $this->actingAs($first)->post(route('user.books.wait', $book))->assertSessionHas('success');
        $this->actingAs($second)->post(route('user.books.wait', $book))->assertSessionHas('success');
        $this->assertSame(2, BookWait::query()->where('user_id', $second->id)->sole()->position());

        $this->actingAs($this->admin)->post(route('admin.loan_requests.mark_returned', Borrowing::query()->sole()))->assertSessionHasNoErrors();
        Notification::assertSentTo($first, BookAvailable::class);
        Notification::assertNotSentTo($second, BookAvailable::class);
        $this->actingAs($first)->get(route('user.dashboard'))->assertOk()->assertSee('sudah tersedia');

        // Giliran pertama dilewatkan, jadi anggota berikutnya dikabari.
        $this->travel(3)->days();
        $this->artisan('library:remind')->assertSuccessful();
        $this->assertNotNull(BookWait::query()->where('user_id', $second->id)->sole()->notified_at);

        $this->actingAs($second)->post(route('user.loans.store'), ['book_ids' => [$book->id]])->assertSessionHasNoErrors();
        $this->assertSame(0, BookWait::query()->where('user_id', $second->id)->count());
    }

    public function test_member_saves_and_removes_a_book(): void
    {
        $book = Book::factory()->create(['title' => 'Madilog']);
        $this->actingAs($this->member)->post(route('user.books.save', $book));
        $this->post(route('user.books.save', $book));
        $this->assertSame(1, $this->member->savedBooks()->count());
        $this->get(route('user.saved.index'))->assertOk()->assertSee('Madilog');
        $this->delete(route('user.books.unsave', $book));
        $this->assertSame(0, $this->member->savedBooks()->count());
    }

    public function test_real_cover_is_saved_only_when_title_and_author_match(): void
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->image('cover.jpg', 200, 300)->getContent();
        Http::fake([
            'covers.openlibrary.org/b/id/7-L.jpg' => Http::response($image),
            'openlibrary.org/*' => Http::response(['docs' => [
                ['title' => 'Cosmos', 'author_name' => ['Orang Lain'], 'cover_i' => 5],
                ['title' => 'Cosmos', 'author_name' => ['Carl Sagan'], 'cover_i' => 7],
            ]]),
        ]);
        $cosmos = Book::factory()->create(['title' => 'Cosmos', 'author' => 'Carl Sagan', 'cover' => null]);
        $other = Book::factory()->create(['title' => 'Madilog', 'author' => 'Tan Malaka', 'cover' => null]);
        $this->artisan('library:covers')->assertSuccessful();

        Storage::disk('public')->assertExists($cosmos->fresh()->cover);
        $this->assertNull($other->fresh()->cover);
    }
}
