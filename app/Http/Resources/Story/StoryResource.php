<?php
/**
 * Resource: StoryResource
 * JSON đầy đủ cho một bộ truyện (dùng cho trang chi tiết & danh sách).
 *
 * - status: trả về cả giá trị integer (value) lẫn mô tả tiếng Việt (label)
 * - genres: lazy-load an toàn bằng whenLoaded()
 * - is_bookmarked: chỉ xuất hiện khi đã được set thủ công từ controller
 */

namespace App\Http\Resources\Story;

use App\Http\Resources\Genre\GenreResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'slug'            => $this->slug,
            'author'          => $this->author,
            'description'     => $this->description,
            'cover_image'     => $this->cover_image,

            // Status: gửi cả int lẫn label để Flutter dễ dùng
            'status' => [
                'value' => $this->status->value,           // 0 | 1 | 2
                'label' => $this->status->description,     // 'Đang ra' | ...
            ],

            // Thống kê
            'view_count'    => $this->view_count,
            'follow_count'  => $this->follow_count,
            'chapter_count' => $this->chapter_count,
            'comment_count' => $this->comment_count,
            'rating'        => (float) $this->rating,
            'rating_count'  => $this->rating_count,

            // Nhãn
            'is_featured'   => $this->is_featured,
            'is_hot'        => $this->is_hot,

            // Timestamps
            'last_chapter_at' => $this->last_chapter_at?->toISOString(),
            'created_at'      => $this->created_at->toISOString(),
            'updated_at'      => $this->updated_at->toISOString(),

            // Relationships - chỉ xuất hiện khi đã eager load
            'genres' => GenreResource::collection($this->whenLoaded('genres')),

            // Trạng thái bookmark của user đang đăng nhập (set từ controller)
            'is_bookmarked' => $this->when(
                isset($this->resource->is_bookmarked),
                $this->resource->is_bookmarked ?? false
            ),
        ];
    }
}
