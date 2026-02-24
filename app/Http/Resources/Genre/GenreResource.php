<?php
/**
 * Resource: GenreResource
 * JSON trả về cho một thể loại truyện.
 */

namespace App\Http\Resources\Genre;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GenreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,
            'story_count' => $this->story_count,
        ];
    }
}
