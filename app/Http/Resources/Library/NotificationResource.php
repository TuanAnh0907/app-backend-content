<?php
/**
 * Resource: NotificationResource
 * JSON trả về cho một thông báo của user.
 * Kèm type label tiếng Việt.
 */

namespace App\Http\Resources\Library;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'type'    => [
                'value' => $this->type->value,
                'label' => $this->type->description,
            ],
            'title'   => $this->title,
            'body'    => $this->body,
            'is_read' => $this->is_read,
            'read_at' => $this->read_at?->toISOString(),

            // Story / chapter liên quan (nếu có)
            'story' => $this->when($this->story_id, fn() => [
                'id'    => $this->story_id,
                'title' => $this->story?->title,
                'slug'  => $this->story?->slug,
            ]),
            'chapter' => $this->when($this->chapter_id, fn() => [
                'id'             => $this->chapter_id,
                'chapter_number' => $this->chapter?->chapter_number,
            ]),

            'created_at' => $this->created_at->toISOString(),
        ];
    }
}
