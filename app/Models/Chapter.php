<?php
/**
 * Model: Chapter (Chương truyện)
 * Lưu nội dung từng chương của một bộ truyện.
 * Mỗi chương thuộc duy nhất về một Story.
 * published_at cho phép lên lịch đăng chương trước.
 *
 * Relationships:
 * - story(): bộ truyện chứa chương này
 * - bookmarks(): các bookmark đoạn trong chương này
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Chapter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'story_id',
        'chapter_number',
        'title',
        'content_path',
        'word_count',
        'view_count',
        'is_vip',
        'published_at',
    ];

    protected $casts = [
        'is_vip'       => 'boolean',
        'published_at' => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    /** Danh sách bookmark đoạn mà users đã đánh dấu trong chương này */
    public function bookmarks(): HasMany
    {
        return $this->hasMany(ChapterBookmark::class);
    }

    // ── Helpers ────────────────────────────────────────────────────

    /** Ước tính thời gian đọc (phút), tốc độ trung bình 200 từ/phút */
    public function estimatedReadingMinutes(): int
    {
        return (int) ceil($this->word_count / 200);
    }
}
