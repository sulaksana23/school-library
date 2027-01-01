<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Kolom teks `category` menutupi relasi category(), sehingga nama kategori tidak pernah tampil.
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('books', 'category')) {
            return;
        }

        DB::table('books')->whereNull('legacy_category')->update(['legacy_category' => DB::raw('category')]);
        Schema::table('books', fn (Blueprint $table) => $table->dropColumn('category'));
    }

    public function down(): void
    {
        Schema::table('books', fn (Blueprint $table) => $table->string('category')->nullable());
        DB::table('books')->update(['category' => DB::raw('legacy_category')]);
    }
};
