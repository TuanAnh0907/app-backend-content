<?php
/**
 * Model: ChapterBookmark (Bookmark đoạn trong chương)
 * Đánh dấu một vị trí cụ thể trong chương truyện.
 * Khác với Bookmark (theo dõi cả bộ truyện),
 * ChapterBookmark đánh dấu đúng đoạn văn user muốn ghi nhớ.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChapterBookmark extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'chapter_id',
        'position',
        'note',
    ];

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
