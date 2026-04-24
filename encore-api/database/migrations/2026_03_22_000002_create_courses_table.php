<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('thumbnail')->nullable();
            $table->text('desc')->nullable();
            $table->foreignId('type_courses_id')->constrained('type_courses')->onDelete('cascade');
            $table->string('instructor_name')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->date('date_publish')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
