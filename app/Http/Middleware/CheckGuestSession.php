<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckGuestSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Phục vụ ưu tiên User đăng nhập: Nếu user có token thật của Sanctum và hợp lệ -> Cho qua luôn.
        if (\Illuminate\Support\Facades\Auth::guard('sanctum')->check()) {
            return $next($request);
        }

        // 2. Không có User Sanctum -> Kiểm tra token Khách vãng lai (Guest Token)
        $guestToken = $request->header('X-Guest-Token');
        if (!$guestToken) {
            return response()->json([
                'message' => 'Truy cập bị từ chối. Vui lòng cung cấp Guest Token hoặc đăng nhập.',
            ], 403);
        }

        // Token lưu DB là bản hash sha256
        $hashedToken = hash('sha256', $guestToken);

        $session = \App\Models\GuestSession::where('token', $hashedToken)
            ->where('expires_at', '>', now())
            ->first();

        if (!$session) {
            return response()->json([
                'message' => 'Guest Token không hợp lệ hoặc đã hết hạn.',
            ], 403);
        }

        return $next($request);
    }
}
