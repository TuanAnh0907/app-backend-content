<?php
/**
 * Model: Story (Truyện)
 * Đại diện cho một bộ truyện trong hệ thống.
 * Bao gồm: tiêu đề, tác giả, mô tả, ảnh bìa, trạng thái,
 * thống kê (lượt xem, follow, rating), nhãn hot/featured.
 *
 * Relationships:
 * - genres(): thể loại (nhiều-nhiều)
 * - chapters(): danh sách chương
 * - bookmarks(): user đang theo dõi
 * - readingHistories(): tiến độ đọc của users
 * - ratings(): đánh giá sao
 * - comments(): bình luận (chỉ bình luận gốc, không reply)
 *
 * Scopes: hot(), featured(), completed()
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use BenSampo\Enum\Traits\CastsEnums;
use App\Enums\StoryStatus;

class Story extends Model
{
    use HasFactory, SoftDeletes, CastsEnums;

    /** Route Model Binding dùng 'slug' thay vì 'id' */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected $fillable = [
        'title',
        'slug',
        'author',
        'description',
        'cover_image',
        'status',
        'view_count',
        'follow_count',
        'chapter_count',
        'comment_count',
        'rating',
        'rating_count',
        'is_featured',
        'is_hot',
        'last_chapter_at',
    ];

    protected $casts = [
        'status'         => StoryStatus::class, // EnumCast: int -> StoryStatus
        'is_featured'    => 'boolean',
        'is_hot'         => 'boolean',
        'last_chapter_at'=> 'datetime',
        'rating'         => 'decimal:1',
    ];

    // ── Relationships ──────────────────────────────────────────────

    /** Thể loại (nhiều-nhiều qua story_genre) */
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'story_genre');
    }

    /** Danh sách chương, sắp xếp theo số chương tăng dần */
    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class)->orderBy('chapter_number');
    }

    /** User đang theo dõi truyện này */
    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    /** Tiến độ đọc của các user */
    public function readingHistories(): HasMany
    {
        return $this->hasMany(ReadingHistory::class);
    }

    /** Đánh giá sao của users */
    public function ratings(): HasMany
    {
        return $this->hasMany(StoryRating::class);
    }

    /** Bình luận gốc (không lấy reply con) */
    public function comments(): HasMany
    {
        return $this->hasMany(StoryComment::class)
            ->whereNull('parent_id')
            ->orderByDesc('created_at');
    }

    // ── Scopes ─────────────────────────────────────────────────────

    /** Chỉ lấy truyện hot */
    public function scopeHot($query)
    {
        return $query->where('is_hot', true);
    }

    /** Chỉ lấy truyện đề cử (featured) */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /** Chỉ lấy truyện hoàn thành */
    public function scopeCompleted($query)
    {
        return $query->where('status', StoryStatus::Completed);
    }

    // ── Helpers ────────────────────────────────────────────────────

    /** Tính lại rating trung bình sau khi có đánh giá mới */
    public function recalculateRating(): void
    {
        $avg   = $this->ratings()->avg('rating') ?? 0;
        $count = $this->ratings()->count();

        $this->update([
            'rating'       => round($avg, 1),
            'rating_count' => $count,
        ]);
    }
}
