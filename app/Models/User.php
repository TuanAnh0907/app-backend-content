<?php
/**
 * Model: User (Người dùng)
 * Đại diện cho tài khoản người dùng trong hệ thống.
 * Xác thực API qua Laravel Sanctum (token-based).
 * Phân quyền qua Spatie Permission (role: admin, user...).
 * Avatar hiển thị qua Gravatar (không lưu DB - tự sinh từ email).
 *
 * Relationships:
 * - bookmarks(): truyện đang theo dõi
 * - readingHistories(): tiến độ đọc từng truyện
 * - readingSetting(): cài đặt giao diện đọc
 * - ratings(): đánh giá sao đã gửi
 * - comments(): bình luận đã viết
 * - notifications(): thông báo nhận được
 * - chapterBookmarks(): bookmark đoạn trong chương
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'total_chapters_read',
        'total_reading_time',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'    => 'datetime',
            'password'             => 'hashed',
            'total_chapters_read'  => 'integer',
            'total_reading_time'   => 'integer',
        ];
    }

    // ── Helpers ────────────────────────────────────────────────────

    /** URL avatar Gravatar tự sinh từ email */
    public function getGravatarAttribute(): string
    {
        $hash = md5(strtolower(trim($this->email)));
        return "https://www.gravatar.com/avatar/{$hash}?d=identicon&s=200";
    }

    /** Kiểm tra user đã bookmark truyện này chưa */
    public function hasBookmarked(int $storyId): bool
    {
        return $this->bookmarks()->where('story_id', $storyId)->exists();
    }

    /** Lấy tiến độ đọc của một bộ truyện cụ thể */
    public function readingProgressFor(int $storyId): ?ReadingHistory
    {
        return $this->readingHistories()->where('story_id', $storyId)->first();
    }

    // ── Relationships ──────────────────────────────────────────────

    /** Tủ sách: truyện đang theo dõi */
    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    /** Lịch sử đọc, sắp xếp theo thời gian đọc gần nhất */
    public function readingHistories(): HasMany
    {
        return $this->hasMany(ReadingHistory::class)->orderByDesc('last_read_at');
    }

    /** Cài đặt giao diện đọc truyện (1 user = 1 bộ cài đặt) */
    public function readingSetting(): HasOne
    {
        return $this->hasOne(UserReadingSetting::class);
    }

    /** Danh sách đánh giá sao đã gửi */
    public function ratings(): HasMany
    {
        return $this->hasMany(StoryRating::class);
    }

    /** Danh sách bình luận đã viết */
    public function comments(): HasMany
    {
        return $this->hasMany(StoryComment::class);
    }

    /** Thông báo nhận được (mặc định chưa đọc trước) */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class)->orderByDesc('created_at');
    }

    /** Bookmark đoạn cụ thể trong chương */
    public function chapterBookmarks(): HasMany
    {
        return $this->hasMany(ChapterBookmark::class);
    }
}
