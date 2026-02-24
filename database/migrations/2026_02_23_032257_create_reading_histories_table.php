<?php
/**
 * Migration: create_reading_histories_table
 * Lưu tiến độ đọc của user cho từng bộ truyện.
 *
 * Mỗi user chỉ có 1 record per story (unique user_id + story_id).
 * Khi user mở lại truyện, app dùng record này để resume đúng chương và vị trí scroll.
 * reading_time_seconds: tổng thời gian user đã đọc bộ truyện này (giây).
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('story_id')->constrained()->cascadeOnDelete();

            // Chương đang đọc
            $table->foreignId('chapter_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('chapter_number')->default(1);     // Số chương (cache để không cần join)

            // Vị trí đọc trong chương (0–100%)
            $table->unsignedTinyInteger('scroll_position')->default(0);

            // Thời gian thực tế user đọc (dùng cho thống kê "Tổng thời gian đọc")
            $table->unsignedBigInteger('reading_time_seconds')->default(0);

            $table->timestamp('last_read_at')->useCurrent();    // Thời gian đọc gần nhất
            $table->timestamps();

            $table->unique(['user_id', 'story_id']);  // Mỗi user chỉ có 1 record/truyện
            $table->index(['user_id', 'last_read_at']); // Query lịch sử sắp xếp theo thời gian
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_histories');
    }
};
