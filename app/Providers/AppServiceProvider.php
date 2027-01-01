<?php

namespace App\Providers;

use App\Models\User;
use App\Support\LibrarySettings;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        LibrarySettings::apply();

        Paginator::defaultView('vendor.pagination.library');
        Paginator::defaultSimpleView('vendor.pagination.library');

        ResetPassword::toMailUsing(fn (User $user, string $token) => (new MailMessage)
            ->subject('Ganti kata sandi perpustakaan')
            ->greeting('Halo '.$user->name.',')
            ->line('Ada permintaan untuk mengganti kata sandi akun Anda.')
            ->action('Buat kata sandi baru', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line('Tautan ini berlaku 60 menit. Abaikan email ini kalau bukan Anda yang meminta.')
            ->salutation('Salam, '.config('library.name')));

        // Per akun, karena satu sekolah biasanya memakai satu alamat IP.
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(5)->by('account:'.Str::lower($request->string('email')->toString()).'|'.$request->ip()),
            Limit::perMinute(60)->by('ip:'.$request->ip()),
        ]);
    }
}
