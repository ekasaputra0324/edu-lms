<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_instructor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('instructor_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();

            $table->unique(['course_id', 'instructor_id']);
        });

        // Migrate existing data
        DB::statement('INSERT INTO course_instructor (course_id, instructor_id, created_at, updated_at) SELECT id, instructor_id, NOW(), NOW() FROM courses WHERE instructor_id IS NOT NULL');

        // Drop old column
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['instructor_id']);
            $table->dropColumn('instructor_id');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('instructor_id')->nullable()->constrained()->nullOnDelete();
        });

        // Migrate data back (first instructor only)
        $pivots = DB::table('course_instructor')
            ->select('course_id', DB::raw('MIN(instructor_id) as instructor_id'))
            ->groupBy('course_id')
            ->get();

        foreach ($pivots as $pivot) {
            DB::table('courses')
                ->where('id', $pivot->course_id)
                ->update(['instructor_id' => $pivot->instructor_id]);
        }

        Schema::dropIfExists('course_instructor');
    }
};
