<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instructors', function (Blueprint $table) {
            $table->text('bio')->nullable()->after('avatar');
            $table->string('email')->nullable()->after('bio');
            $table->string('phone')->nullable()->after('email');
            $table->string('expertise')->nullable()->after('phone');
            $table->text('experience')->nullable()->after('expertise');
            $table->text('education')->nullable()->after('experience');
        });
    }

    public function down(): void
    {
        Schema::table('instructors', function (Blueprint $table) {
            $table->dropColumn(['bio', 'email', 'phone', 'expertise', 'experience', 'education']);
        });
    }
};
