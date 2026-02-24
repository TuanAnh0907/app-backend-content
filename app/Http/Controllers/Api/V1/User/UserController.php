<?php
/**
 * Controller: UserController
 * Hồ sơ cá nhân và cài đặt đọc truyện.
 * Trả về UserResource / UserReadingSettingResource.
 */

namespace App\Http\Controllers\Api\V1\User;

use App\Enums\FontFamily;
use App\Enums\ReaderTheme;
use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserReadingSettingResource;
use App\Http\Resources\User\UserResource;
use App\Models\UserReadingSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * GET /api/v1/user/profile
     */
    public function profile(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    /**
     * PUT /api/v1/user/profile
     * Cập nhật tên, email hoặc đổi mật khẩu.
     * Không hỗ trợ avatar upload — dùng Gravatar.
     */
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'             => ['sometimes', 'string', 'max:255'],
            'email'            => ['sometimes', 'string', 'email', Rule::unique('users')->ignore($user->id)],
            'password'         => ['sometimes', 'string', 'min:8', 'confirmed'],
            'current_password' => ['required_with:password', 'string'],
        ]);

        // Xác nhận mật khẩu hiện tại trước khi đổi mới
        if (isset($validated['password'])) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['message' => 'Mật khẩu hiện tại không đúng.'], 422);
            }
            $validated['password'] = Hash::make($validated['password']);
        }

        unset($validated['current_password']);
        $user->update($validated);

        return response()->json([
            'message' => 'Cập nhật hồ sơ thành công.',
            'user'    => new UserResource($user->fresh()),
        ]);
    }

    /**
     * GET /api/v1/user/reading-setting
     * Lấy cài đặt giao diện đọc truyện (tự tạo nếu chưa có).
     */
    public function readingSetting(Request $request): UserReadingSettingResource
    {
        $setting = UserReadingSetting::firstOrCreate(
            ['user_id' => $request->user()->id],
            [
                'font_size'   => 17,
                'line_height' => 1.85,
                'theme'       => ReaderTheme::Dark,
                'font_family' => FontFamily::Default_,
            ]
        );

        return new UserReadingSettingResource($setting);
    }

    /**
     * PUT /api/v1/user/reading-setting
     * Cập nhật cài đặt giao diện đọc.
     *
     * Body: font_size, line_height, theme (0|1|2), font_family (0|1|2)
     */
    public function updateReadingSetting(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'font_size'   => ['sometimes', 'integer', 'min:12', 'max:32'],
            'line_height' => ['sometimes', 'numeric', 'min:1.0', 'max:3.0'],
            'theme'       => ['sometimes', 'integer', 'in:0,1,2'],
            'font_family' => ['sometimes', 'integer', 'in:0,1,2'],
        ]);

        $setting = UserReadingSetting::updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return response()->json([
            'message' => 'Đã lưu cài đặt đọc.',
            'setting' => new UserReadingSettingResource($setting),
        ]);
    }
}
