<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Users - filter by role
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
        });

        // Payments - filter by status, date range, aggregation
        Schema::table('payments', function (Blueprint $table) {
            $table->index('status');
            $table->index('date');
            $table->index(['status', 'date']);
        });

        // Transactions - sort by date
        Schema::table('transactions', function (Blueprint $table) {
            $table->index('date');
        });

        // Courses - search by title, filter by instructor
        Schema::table('courses', function (Blueprint $table) {
            $table->index('title');
        });

        // News Events - filter by published, category, event_date
        Schema::table('news_events', function (Blueprint $table) {
            $table->index('is_published');
            $table->index('category');
            $table->index('event_date');
        });

        // Vouchers - filter by active, validity, visibility
        Schema::table('vouchers', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('end_date');
            $table->index('visibility');
        });

        // Materials - sort by order, filter by section
        Schema::table('materials', function (Blueprint $table) {
            $table->index('order');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['date']);
            $table->dropIndex(['status', 'date']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['date']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex(['title']);
        });

        Schema::table('news_events', function (Blueprint $table) {
            $table->dropIndex(['is_published']);
            $table->dropIndex(['category']);
            $table->dropIndex(['event_date']);
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['end_date']);
            $table->dropIndex(['visibility']);
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->dropIndex(['order']);
        });
    }
};
