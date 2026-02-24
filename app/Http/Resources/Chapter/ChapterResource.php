<?php
/**
 * Resource: ChapterResource
 * JSON đầy đủ cho một chương (kèm nội dung).
 * Dùng trong API GET /stories/{slug}/chapters/{number}
 *
 * Trả về story metadata nhúng (để Flutter hiển thị title bar).
 */

namespace App\Http\Resources\Chapter;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChapterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'story_id'       => $this->story_id,
            'chapter_number' => $this->chapter_number,
            'title'          => $this->title,
            'content'        => $this->content,       // Nội dung đầy đủ
            'word_count'     => $this->word_count,
            'view_count'     => $this->view_count,
            'is_vip'         => $this->is_vip,
            'published_at'   => $this->published_at?->toISOString(),
            'created_at'     => $this->created_at->toISOString(),
            'updated_at'     => $this->updated_at->toISOString(),

            // Story info nhúng - chỉ xuất hiện khi đã được set từ controller
            'story' => $this->when(
                isset($this->resource->story_info),
                $this->resource->story_info ?? null
            ),
        ];
    }
}
