<?php
/**
 * Enum: ReaderTheme - Giao diện màn hình đọc truyện
 * Lưu DB dưới dạng: tinyint (0, 1, 2)
 * Dùng trong: user_reading_settings.theme
 */

namespace App\Enums;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Attributes\Description;

final class ReaderTheme extends Enum
{
    #[Description('Tối')]
    const Dark = 0;

    #[Description('Sáng')]
    const Light = 1;

    #[Description('Sepia')]
    const Sepia = 2;
}
