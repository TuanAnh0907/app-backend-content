<?php
/**
 * Model: Bookmark (Tủ sách / Truyện theo dõi)
 * Lưu danh sách truyện user đã theo dõi.
 * Mỗi user chỉ được bookmark 1 lần/story (unique user_id+story_id).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bookmark extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'story_id'];

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
