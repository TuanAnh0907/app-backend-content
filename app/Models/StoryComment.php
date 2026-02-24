<?php
/**
 * Model: StoryComment (Bình luận truyện)
 * Hỗ trợ cấu trúc nested: một bình luận có thể có nhiều replies.
 * - parent_id = null → bình luận gốc
 * - parent_id != null → reply cho bình luận khác
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StoryComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'story_id',
        'parent_id',
        'content',
        'like_count',
        'is_hidden',
    ];

    protected $casts = [
        'is_hidden' => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Bình luận cha (nếu đây là reply) */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(StoryComment::class, 'parent_id');
    }

    /** Danh sách reply của bình luận này */
    public function replies(): HasMany
    {
        return $this->hasMany(StoryComment::class, 'parent_id')->with('user');
    }
}
