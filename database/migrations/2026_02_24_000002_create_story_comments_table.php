<?php
/**
 * Migration: create_story_comments_table
 * Lưu bình luận của user trên trang chi tiết truyện.
 *
 * Hỗ trợ cấu trúc nested comments (reply):
 * - parent_id = null → bình luận gốc
 * - parent_id = id bình luận khác → reply
 *
 * like_count: số lượt thích bình luận (cache, cập nhật qua Event).
 * is_hidden: ẩn bình luận vi phạm (admin quản lý).
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('story_id')->constrained()->cascadeOnDelete();

            // Hỗ trợ reply: parent_id trỏ về bình luận gốc
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('story_comments')
                  ->nullOnDelete();

            $table->text('content');                           // Nội dung bình luận
            $table->unsignedInteger('like_count')->default(0); // Số lượt thích (cache)
            $table->boolean('is_hidden')->default(false);      // Ẩn bởi admin
            $table->timestamps();

            $table->index(['story_id', 'created_at']); // Lấy bình luận mới nhất theo truyện
            $table->index('parent_id');                 // Lấy danh sách reply
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_comments');
    }
};
