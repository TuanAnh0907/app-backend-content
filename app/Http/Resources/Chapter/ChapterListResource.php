<?php
/**
 * Resource: ChapterListResource
 * JSON gọn cho danh sách chương (không có content).
 * Dùng trong API GET /stories/{slug}/chapters
 */

namespace App\Http\Resources\Chapter;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChapterListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'chapter_number' => $this->chapter_number,
            'title'          => $this->title,
            'word_count'     => $this->word_count,
            'is_vip'         => $this->is_vip,
            'view_count'     => $this->view_count,
            'published_at'   => $this->published_at?->toISOString(),
            'created_at'     => $this->created_at->toISOString(),
        ];
    }
}
