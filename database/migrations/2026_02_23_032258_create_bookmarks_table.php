<?php
/**
 * Migration: create_bookmarks_table
 * Lưu danh sách truyện user đã theo dõi (Tủ sách).
 *
 * Mỗi user chỉ được follow 1 lần per story (unique user_id + story_id).
 * Khi user bấm "Theo dõi", record này được tạo và follow_count trên stories tăng 1.
 * Khi bấm "Bỏ theo dõi", record bị xóa và follow_count giảm 1.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('story_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'story_id']); // Mỗi user chỉ bookmark 1 lần/truyện
            $table->index(['user_id', 'created_at']); // Sắp xếp tủ sách theo thời gian thêm
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};
