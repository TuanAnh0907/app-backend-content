<?php
/**
 * Migration: create_user_reading_settings_table
 * Lưu cài đặt giao diện đọc truyện của từng user.
 *
 * Mỗi user chỉ có 1 bản cài đặt (unique user_id).
 * Được tạo tự động khi user lần đầu mở màn Reader.
 * Flutter app sẽ sync settings này khi đăng nhập.
 *
 * Các cài đặt:
 * - font_size    : Cỡ chữ (px), mặc định 17
 * - line_height  : Khoảng cách dòng (x1.0 → x3.0), mặc định 1.85
 * - theme        : Giao diện đọc (dark / light / sepia)
 * - font_family  : Font chữ ('default', 'serif', 'mono')
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_reading_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete(); // 1 user = 1 bộ cài đặt

            $table->unsignedTinyInteger('font_size')->default(17);      // Cỡ chữ (12–32px)
            $table->decimal('line_height', 3, 2)->default(1.85);        // Khoảng dòng (1.00–3.00)
            // Giao diện đọc: 0=Tối, 1=Sáng, 2=Sepia (ReaderTheme enum)
            $table->unsignedTinyInteger('theme')->default(0);
            // Font chữ: 0=Mặc định, 1=Serif, 2=Mono (FontFamily enum)
            $table->unsignedTinyInteger('font_family')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_reading_settings');
    }
};
