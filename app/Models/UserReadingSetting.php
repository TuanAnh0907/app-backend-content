<?php
/**
 * Model: UserReadingSetting (Cài đặt đọc truyện)
 * Lưu giao diện đọc của từng user: cỡ chữ, khoảng dòng, theme, font.
 * Mỗi user có duy nhất 1 record (hasOne từ User).
 * Được tạo tự động khi user lần đầu mở Reader (firstOrCreate).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use BenSampo\Enum\Traits\CastsEnums;
use App\Enums\ReaderTheme;
use App\Enums\FontFamily;

class UserReadingSetting extends Model
{
    use HasFactory, CastsEnums;

    protected $fillable = [
        'user_id',
        'font_size',
        'line_height',
        'theme',
        'font_family',
    ];

    protected $casts = [
        'font_size'   => 'integer',
        'line_height' => 'decimal:2',
        'theme'       => ReaderTheme::class,  // EnumCast: int -> ReaderTheme
        'font_family' => FontFamily::class,   // EnumCast: int -> FontFamily
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
