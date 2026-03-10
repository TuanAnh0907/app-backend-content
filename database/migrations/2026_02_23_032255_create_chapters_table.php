<?php
/**
 * Migration: create_chapters_table
 * Tạo bảng chapters - nội dung từng chương truyện.
 *
 * Mỗi chương thuộc về một bộ truyện (story_id).
 * chapter_number là thứ tự chương, unique per story.
 * word_count dùng để ước lượng thời gian đọc.
 * published_at cho phép lên lịch đăng chương trước (schedule publish).
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('story_id')->constrained()->cascadeOnDelete(); // Thuộc bộ truyện nào
            $table->unsignedInteger('chapter_number');                       // Số thứ tự chương
            $table->string('title')->nullable();                             // Tiêu đề chương (nullable vì có thể chỉ có số)
            $table->string('content_path');                                  // Đường dẫn tương đối file nội dung chương
            $table->unsignedInteger('word_count')->default(0);               // Số từ (ước lượng thời gian đọc)
            $table->unsignedBigInteger('view_count')->default(0);            // Lượt xem chương
            $table->boolean('is_vip')->default(false);                       // Chương VIP (cần coin/premium)
            $table->timestamp('published_at')->nullable();                   // Lên lịch đăng (null = đăng ngay)
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['story_id', 'chapter_number']);  // Mỗi truyện chỉ có 1 chương X
            $table->index('story_id');
            $table->index('chapter_number');
            $table->index('published_at');                   // Lọc chương đã publish
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chapters');
    }
};
