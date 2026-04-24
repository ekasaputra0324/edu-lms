<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_events', function (Blueprint $table) {
            $table->string('link_name')->nullable()->after('description');
            $table->string('link', 500)->nullable()->after('link_name');
            $table->string('file_name')->nullable()->after('link');
            $table->string('file')->nullable()->after('file_name');
        });
    }

    public function down(): void
    {
        Schema::table('news_events', function (Blueprint $table) {
            $table->dropColumn(['link_name', 'link', 'file_name', 'file']);
        });
    }
};
