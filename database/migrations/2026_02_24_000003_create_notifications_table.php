<?php
/**
 * Migration: create_notifications_table
 * Lưu thông báo gửi đến user trong app.
 *
 * Các loại thông báo (type):
 * - 'new_chapter' : Truyện đang theo dõi có chương mới
 * - 'system'      : Thông báo hệ thống (bảo trì, cập nhật app...)
 *
 * story_id / chapter_id nullable vì thông báo system không gắn với truyện.
 * is_read + read_at dùng để đánh dấu đã đọc.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Người nhận thông báo

            // Loại thông báo: 0=Chương mới, 1=Hệ thống (NotificationType enum)
            $table->unsignedTinyInteger('type')->default(0);

            // Gắn với truyện / chương (nullable cho thông báo hệ thống)
            $table->foreignId('story_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('chapter_id')->nullable()->constrained()->nullOnDelete();

            $table->string('title');              // Tiêu đề thông báo
            $table->text('body')->nullable();     // Nội dung chi tiết

            $table->boolean('is_read')->default(false); // Đã đọc chưa
            $table->timestamp('read_at')->nullable();   // Thời điểm đọc

            $table->timestamps();

            $table->index(['user_id', 'is_read', 'created_at']); // Query thông báo chưa đọc
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
