<?php
/**
 * Resource: UserReadingSettingResource
 * JSON trả về cài đặt giao diện đọc truyện của user.
 * Trả về cả integer value lẫn label cho theme và font_family.
 */

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserReadingSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'font_size'   => $this->font_size,
            'line_height' => (float) $this->line_height,

            // Theme: int + label
            'theme' => [
                'value' => $this->theme->value,
                'label' => $this->theme->description,
            ],

            // Font family: int + label
            'font_family' => [
                'value' => $this->font_family->value,
                'label' => $this->font_family->description,
            ],

            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
