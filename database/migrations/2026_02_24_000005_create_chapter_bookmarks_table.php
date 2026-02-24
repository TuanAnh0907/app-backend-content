<?php
/**
 * Migration: create_chapter_bookmarks_table
 * Lưu vị trí bookmark trong một chương cụ thể.
 *
 * Khác với bookmarks (theo dõi cả bộ truyện),
 * chapter_bookmarks đánh dấu một đoạn văn cụ thể trong chương
 * để user có thể quay lại đúng điểm đó sau.
 *
 * position: vị trí đánh dấu trong chương (0–100, tính theo %)
 * note: ghi chú ngắn của user tại vị trí đó (tùy chọn)
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chapter_bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('chapter_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('position');         // Vị trí trong chương (0–100%)
            $table->string('note', 500)->nullable();         // Ghi chú của user
            $table->timestamps();

            $table->index(['user_id', 'chapter_id']);        // Lấy bookmark của user trong chương
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chapter_bookmarks');
    }
};
