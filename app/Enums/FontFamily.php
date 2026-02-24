<?php
/**
 * Enum: FontFamily - Font chữ trong màn hình đọc truyện
 * Lưu DB dưới dạng: tinyint (0, 1, 2)
 * Dùng trong: user_reading_settings.font_family
 */

namespace App\Enums;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Attributes\Description;

final class FontFamily extends Enum
{
    #[Description('Mặc định')]
    const Default_ = 0;

    #[Description('Serif')]
    const Serif = 1;

    #[Description('Monospace')]
    const Mono = 2;
}
