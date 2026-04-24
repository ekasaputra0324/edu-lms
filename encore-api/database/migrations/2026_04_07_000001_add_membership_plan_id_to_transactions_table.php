<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->uuid('membership_plan_id')->nullable()->after('course_id');
            $table->foreign('membership_plan_id')->references('id')->on('membership_plans')->onDelete('set null');
        });

        // Make course_id nullable (membership transactions don't have a course)
        Schema::table('transactions', function (Blueprint $table) {
            $table->uuid('course_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['membership_plan_id']);
            $table->dropColumn('membership_plan_id');
        });
    }
};
