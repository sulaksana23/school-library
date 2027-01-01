<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Formulir buku membolehkan pengarang kosong, tetapi kolomnya menolak.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', fn (Blueprint $table) => $table->string('author')->nullable()->change());
    }

    public function down(): void
    {
        DB::table('books')->whereNull('author')->update(['author' => '']);
        Schema::table('books', fn (Blueprint $table) => $table->string('author')->nullable(false)->change());
    }
};
