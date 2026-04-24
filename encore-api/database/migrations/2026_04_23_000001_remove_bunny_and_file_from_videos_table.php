<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            if (Schema::hasColumn('videos', 'bunny_video_id')) {
                $table->dropColumn('bunny_video_id');
            }
            if (Schema::hasColumn('videos', 'file')) {
                $table->dropColumn('file');
            }
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->string('bunny_video_id')->nullable()->after('link');
            $table->string('file')->nullable()->after('link');
        });
    }
};
