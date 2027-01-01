<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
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
        Paginator::useBootstrapFive();

        // Per akun, karena satu sekolah biasanya memakai satu alamat IP.
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(5)->by('account:'.Str::lower($request->string('email')->toString()).'|'.$request->ip()),
            Limit::perMinute(60)->by('ip:'.$request->ip()),
        ]);

        if ($this->app->runningUnitTests()) {
            return;
        }

        if (! $this->app->isLocal()) {
            return;
        }

        // Commands such as key:generate and migrate must work before the database is ready.
        if (! rescue(fn () => Schema::hasTable('users'), false, report: false)) {
            return;
        }

        if (User::query()->exists()) {
            return;
        }

        User::query()->create([
            'name' => 'Admin Demo',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'role' => 'admin',
            'status_akun' => 'active',
            'is_approved' => true,
            'status' => 'active',
        ]);

        User::query()->create([
            'name' => 'Admin Perpus',
            'email' => 'admin@perpus.test',
            'password' => 'password123',
            'role' => 'admin',
            'status_akun' => 'active',
            'is_approved' => true,
            'status' => 'active',
        ]);

        User::query()->create([
            'name' => 'User Aktif',
            'email' => 'user@perpus.test',
            'password' => 'password123',
            'role' => 'user',
            'status_akun' => 'active',
            'is_approved' => true,
            'status' => 'active',
        ]);
    }
}
