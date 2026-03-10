<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\GuestSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    /**
     * POST /api/v1/guest/init
     * Khởi tạo Guest Token cho thiết bị / người dùng vãng lai
     */
    public function initGuest(Request $request): JsonResponse
    {
        $request->validate([
            'device_id' => ['required', 'string', 'max:255'],
        ]);

        $deviceId = $request->input('device_id');

        // Tái sử dụng token nếu thiết bị đã xin trước đó (và còn hạn)
        // Hoặc có thể xóa token cũ sinh token mới tùy chính sách.
        // Ở đây ta xoá cái cũ, cấp cái mới cho chắc ăn.
        GuestSession::where('device_id', $deviceId)->delete();

        $token = Str::random(60);

        $session = GuestSession::create([
            'device_id'  => $deviceId,
            'token'      => hash('sha256', $token), // Lưu bản hash trong DB để bảo mật
            'ip_address' => $request->ip(),
            'expires_at' => now()->addDays(7), // Guest token sống 30 ngày
        ]);

        return response()->json([
            'message'     => 'Khởi tạo phiên Khách thành công.',
            'guest_token' => $token,
            'expires_at'  => $session->expires_at,
        ]);
    }
}
