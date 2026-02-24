<?php
/**
 * Migration: create_stories_table
 * Tạo bảng stories - thông tin chính của bộ truyện.
 * Bao gồm: tiêu đề, tác giả, mô tả, trạng thái, lượt xem,
 * đánh giá sao, nhãn hot/featured, thời gian cập nhật chương cuối.
 *
 * Indexes được tối ưu cho các query phổ biến:
 * - Danh sách truyện mới cập nhật (last_chapter_at DESC)
 * - Danh sách truyện hot (is_hot)
 * - Lọc theo trạng thái (status)
 * - Tìm kiếm nhanh theo slug
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->string('title');                               // Tên truyện
            $table->string('slug')->unique();                      // Slug URL (vd: than-dao-de-ton)
            $table->string('author', 150)->nullable();             // Tên tác giả
            $table->text('description')->nullable();               // Mô tả / giới thiệu truyện
            $table->string('cover_image')->nullable();             // Đường dẫn ảnh bìa

            // Trạng thái: 0=Đang ra, 1=Hoàn thành, 2=Tạm dừng (StoryStatus enum)
            $table->unsignedTinyInteger('status')->default(0);

            // Thống kê - cập nhật dần theo từng hành động của user
            $table->unsignedBigInteger('view_count')->default(0);     // Tổng lượt xem
            $table->unsignedBigInteger('follow_count')->default(0);   // Số người theo dõi
            $table->unsignedInteger('chapter_count')->default(0);     // Cache tổng số chương
            $table->unsignedInteger('comment_count')->default(0);     // Cache tổng số bình luận
            $table->decimal('rating', 3, 1)->default(0);              // Điểm đánh giá trung bình (0-5)
            $table->unsignedInteger('rating_count')->default(0);      // Số lượt đánh giá

            // Nhãn nổi bật - admin gán thủ công
            $table->boolean('is_featured')->default(false);   // Truyện đề cử (banner slider)
            $table->boolean('is_hot')->default(false);         // Truyện HOT (top lượt xem)

            $table->timestamp('last_chapter_at')->nullable();  // Thời điểm cập nhật chương mới nhất
            $table->softDeletes();
            $table->timestamps();

            // Indexes tối ưu query
            $table->index('slug');
            $table->index('status');
            $table->index('is_featured');
            $table->index('is_hot');
            $table->index('last_chapter_at');
            $table->index('view_count');
            $table->index('rating');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
