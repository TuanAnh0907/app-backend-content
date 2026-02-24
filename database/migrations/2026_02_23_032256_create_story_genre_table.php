<?php
/**
 * Migration: create_story_genre_table
 * Bảng pivot nhiều-nhiều giữa stories và genres.
 * Một truyện có thể thuộc nhiều thể loại (vd: Tiên Hiệp + Hệ Thống).
 * Một thể loại có thể chứa nhiều truyện.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_genre', function (Blueprint $table) {
            $table->foreignId('story_id')->constrained()->cascadeOnDelete();
            $table->foreignId('genre_id')->constrained()->cascadeOnDelete();
            $table->primary(['story_id', 'genre_id']); // Composite primary key
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_genre');
    }
};
