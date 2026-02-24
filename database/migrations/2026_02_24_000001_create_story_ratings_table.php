<?php
/**
 * Migration: create_story_ratings_table
 * Lưu đánh giá sao (1–5) của user cho từng bộ truyện.
 *
 * Mỗi user chỉ được đánh giá 1 lần per story (unique user_id + story_id).
 * Sau khi thêm/sửa/xóa rating, cần cập nhật lại:
 *   - stories.rating (điểm trung bình)
 *   - stories.rating_count (tổng lượt đánh giá)
 * → Nên xử lý qua Observer hoặc Event.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('story_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');          // Điểm: 1, 2, 3, 4, 5
            $table->text('review')->nullable();             // Nhận xét ngắn (tùy chọn)
            $table->timestamps();

            $table->unique(['user_id', 'story_id']);        // 1 user chỉ rate 1 lần/truyện
            $table->index(['story_id', 'rating']);           // Tính điểm trung bình nhanh
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_ratings');
    }
};
