<?php
/**
 * Enum: StoryStatus - Trạng thái bộ truyện
 * Lưu DB dưới dạng: tinyint (0, 1, 2)
 * Dùng trong: stories.status
 */

namespace App\Enums;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Attributes\Description;

final class StoryStatus extends Enum
{
    #[Description('Đang ra')]
    const Ongoing = 0;

    #[Description('Hoàn thành')]
    const Completed = 1;

    #[Description('Tạm dừng')]
    const Hiatus = 2;
}
