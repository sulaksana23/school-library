<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'library:admin {email} {--name=Admin}';

    protected $description = 'Membuat akun admin, misalnya untuk pemasangan baru tanpa data contoh';

    public function handle(): int
    {
        $data = ['email' => $this->argument('email'), 'name' => $this->option('name'), 'password' => $this->secret('Kata sandi, minimal 8 huruf')];
        $validator = Validator::make($data, [
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);
        if ($validator->fails()) {
            collect($validator->errors()->all())->each(fn (string $message) => $this->error($message));

            return self::FAILURE;
        }

        User::query()->create($data + ['role' => 'admin', 'status_akun' => 'active', 'is_approved' => true, 'status' => 'active']);
        $this->info('Akun admin '.$data['email'].' siap dipakai.');

        return self::SUCCESS;
    }
}
