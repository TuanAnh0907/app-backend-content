<?php
/**
 * Migration: create_genres_table
 * Tạo bảng genres - thể loại truyện.
 * Dùng để phân loại: Tiên Hiệp, Huyền Huyễn, Đô Thị, Dị Giới...
 * Liên kết với stories qua bảng pivot story_genre (nhiều - nhiều).
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genres', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);                // Tên thể loại (vd: Tiên Hiệp)
            $table->string('slug', 100)->unique();      // Slug dùng cho URL (vd: tien-hiep)
            $table->text('description')->nullable();    // Mô tả thể loại
            $table->unsignedInteger('story_count')->default(0); // Cache số truyện thuộc thể loại
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('genres');
    }
};
