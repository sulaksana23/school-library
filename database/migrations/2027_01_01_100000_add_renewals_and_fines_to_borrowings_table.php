<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table): void {
            $table->unsignedTinyInteger('renewals')->default(0);
            $table->unsignedInteger('fine_amount')->default(0);
            $table->timestamp('fine_paid_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table): void {
            $table->dropColumn(['renewals', 'fine_amount', 'fine_paid_at']);
        });
    }
};
