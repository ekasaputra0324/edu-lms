<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->string('review_status')->default('draft')->after('order');
            $table->foreignUuid('reviewer_id')->nullable()->after('review_status')->constrained('users')->nullOnDelete();
            $table->text('review_notes')->nullable()->after('reviewer_id');
            $table->timestamp('reviewed_at')->nullable()->after('review_notes');
        });
    }

    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewer_id');
            $table->dropColumn(['review_status', 'review_notes', 'reviewed_at']);
        });
    }
};
