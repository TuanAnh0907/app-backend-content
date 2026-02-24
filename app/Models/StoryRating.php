<?php
/**
 * Model: StoryRating (Đánh giá sao)
 * Lưu đánh giá sao (1–5) của user cho một bộ truyện.
 * Sau khi lưu/xóa, cần cập nhật lại stories.rating và stories.rating_count
 * thông qua StoryRatingObserver.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoryRating extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'story_id', 'rating', 'review'];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
