<?php
/**
 * Resource: ReadingHistoryResource
 * JSON trả về cho một record lịch sử đọc.
 * Kèm story rút gọn và thông tin tiến độ.
 */

namespace App\Http\Resources\Library;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReadingHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->id,
            'chapter_number'        => $this->chapter_number,
            'scroll_position'       => $this->scroll_position,        // 0–100%
            'reading_time_seconds'  => $this->reading_time_seconds,
            'last_read_at'          => $this->last_read_at->toISOString(),

            // Story rút gọn
            'story' => $this->whenLoaded('story', fn() => [
                'id'            => $this->story->id,
                'title'         => $this->story->title,
                'slug'          => $this->story->slug,
                'cover_image'   => $this->story->cover_image,
                'chapter_count' => $this->story->chapter_count,
            ]),

            // Chương đang đọc
            'chapter' => $this->whenLoaded('chapter', fn() => $this->chapter ? [
                'id'             => $this->chapter->id,
                'chapter_number' => $this->chapter->chapter_number,
                'title'          => $this->chapter->title,
            ] : null),
        ];
    }
}
