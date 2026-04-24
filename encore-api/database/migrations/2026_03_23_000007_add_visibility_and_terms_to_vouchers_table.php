<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->enum('visibility', ['public', 'private'])->default('public')->after('is_active');
            $table->boolean('is_new_user_only')->default(false)->after('visibility');
            $table->text('terms')->nullable()->after('is_new_user_only');
        });
    }

    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn(['visibility', 'is_new_user_only', 'terms']);
        });
    }
};
