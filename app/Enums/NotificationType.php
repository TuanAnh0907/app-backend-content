<?php
/**
 * Enum: NotificationType - Loại thông báo
 * Lưu DB dưới dạng: tinyint (0, 1)
 * Dùng trong: notifications.type
 */

namespace App\Enums;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Attributes\Description;

final class NotificationType extends Enum
{
    #[Description('Chương mới')]
    const NewChapter = 0;

    #[Description('Hệ thống')]
    const System = 1;
}
