<?php
/**
 * Resource: BookmarkResource
 * JSON trả về cho một bookmark (truyện đang theo dõi).
 * Kèm thông tin story rút gọn.
 */

namespace App\Http\Resources\Library;

use App\Http\Resources\Genre\GenreResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookmarkResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'created_at' => $this->created_at->toISOString(), // Thời gian bắt đầu theo dõi
            'story'      => $this->whenLoaded('story', fn() => [
                'id'              => $this->story->id,
                'title'           => $this->story->title,
                'slug'            => $this->story->slug,
                'cover_image'     => $this->story->cover_image,
                'chapter_count'   => $this->story->chapter_count,
                'last_chapter_at' => $this->story->last_chapter_at?->toISOString(),
                'status' => [
                    'value' => $this->story->status->value,
                    'label' => $this->story->status->description,
                ],
                'genres' => GenreResource::collection(
                    $this->whenLoaded('genres', $this->story->genres ?? collect())
                ),
            ]),
        ];
    }
}
