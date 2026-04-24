<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->enum('type', ['video', 'quiz'])->default('video')->after('name');
            $table->foreignId('quiz_id')->nullable()->after('video_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->dropForeign(['quiz_id']);
            $table->dropColumn(['type', 'quiz_id']);
        });
    }
};
