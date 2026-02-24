<?php
/**
 * Migration: create_users_table
 * Tạo bảng users - tài khoản người dùng.
 * Ngoài các field mặc định của Laravel, bổ sung:
 * - avatar: ảnh đại diện
 * - total_chapters_read: số chương đã đọc (thống kê Profile)
 * - total_reading_time: tổng thời gian đọc (giây, thống kê Profile)
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                    // Tên hiển thị
            $table->string('email')->unique();                         // Email đăng nhập (cũng dùng cho Gravatar)
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            // avatar không lưu DB - dùng Gravatar tự sinh từ email
            $table->unsignedBigInteger('total_chapters_read')->default(0);  // Số chương đã đọc
            $table->unsignedBigInteger('total_reading_time')->default(0);   // Tổng thời gian đọc (giây)
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
