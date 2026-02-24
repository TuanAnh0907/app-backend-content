<?php
/**
 * Resource: UserResource
 * Định nghĩa JSON trả về cho object User.
 * - Ẩn password, remember_token
 * - Thêm gravatar URL (sinh từ email, không lưu DB)
 * - Thêm unread_notifications_count nếu đã load
 */

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'name'                 => $this->name,
            'email'                => $this->email,
            'gravatar'             => $this->gravatar, // Accessor trên User model
            'total_chapters_read'  => $this->total_chapters_read,
            'total_reading_time'   => $this->total_reading_time,   // giây
            'email_verified_at'    => $this->email_verified_at?->toISOString(),
            'created_at'           => $this->created_at->toISOString(),
        ];
    }
}
