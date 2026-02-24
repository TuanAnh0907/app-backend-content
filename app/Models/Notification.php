<?php
/**
 * Model: Notification (Thông báo)
 * Quản lý thông báo trong app cho từng user.
 * Các loại: 'new_chapter' (chương mới) và 'system' (hệ thống).
 * Dùng scope unread() để lấy thông báo chưa đọc.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use BenSampo\Enum\Traits\CastsEnums;
use App\Enums\NotificationType;

class Notification extends Model
{
    use HasFactory, CastsEnums;

    protected $fillable = [
        'user_id',
        'type',
        'story_id',
        'chapter_id',
        'title',
        'body',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'type'    => NotificationType::class, // EnumCast: int -> NotificationType
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    // ── Scopes ─────────────────────────────────────────────────────

    /** Chỉ lấy thông báo chưa đọc */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}
