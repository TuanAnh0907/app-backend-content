<?php
/**
 * Model: ReadingHistory (Lịch sử đọc)
 * Lưu tiến độ đọc của user cho từng bộ truyện:
 * chương đang đọc, vị trí scroll, thời gian đọc gần nhất.
 * Mỗi user chỉ có 1 record/story (unique user_id+story_id).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'story_id',
        'chapter_id',
        'chapter_number',
        'scroll_position',
        'last_read_at',
    ];

    protected $casts = [
        'last_read_at' => 'datetime',
    ];

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
