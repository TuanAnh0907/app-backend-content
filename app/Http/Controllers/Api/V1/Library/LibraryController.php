<?php
/**
 * Controller: LibraryController
 * Tủ sách và lịch sử đọc của user.
 * Trả về Resource classes thay vì raw model.
 */

namespace App\Http\Controllers\Api\V1\Library;

use App\Http\Controllers\Controller;
use App\Http\Resources\Library\BookmarkResource;
use App\Http\Resources\Library\ReadingHistoryResource;
use App\Models\Bookmark;
use App\Models\ReadingHistory;
use App\Models\Story;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LibraryController extends Controller
{
    /**
     * GET /api/v1/library/bookmarks
     * Danh sách truyện user đang theo dõi (Tủ sách).
     */
    public function bookmarks(Request $request): AnonymousResourceCollection
    {
        $bookmarks = $request->user()
            ->bookmarks()
            ->with(['story', 'story.genres'])
            ->latest()
            ->paginate(20);

        return BookmarkResource::collection($bookmarks);
    }

    /**
     * POST /api/v1/library/bookmarks/{storyId}
     * Toggle theo dõi / bỏ theo dõi truyện.
     */
    public function toggleBookmark(Request $request, int $storyId): JsonResponse
    {
        $story = Story::findOrFail($storyId);
        $user  = $request->user();

        $existing = Bookmark::where('user_id', $user->id)
            ->where('story_id', $story->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $story->decrement('follow_count');
            if ($story->follow_count < 0) {
                $story->update(['follow_count' => 0]);
            }
            return response()->json(['bookmarked' => false, 'message' => 'Đã bỏ theo dõi truyện.']);
        }

        Bookmark::create(['user_id' => $user->id, 'story_id' => $story->id]);
        $story->increment('follow_count');

        return response()->json(['bookmarked' => true, 'message' => 'Đã theo dõi truyện.']);
    }

    /**
     * GET /api/v1/library/history
     * Lịch sử đọc (gần nhất trước).
     */
    public function history(Request $request): AnonymousResourceCollection
    {
        $history = $request->user()
            ->readingHistories()
            ->with(['story', 'chapter'])
            ->latest('last_read_at')
            ->paginate(20);

        return ReadingHistoryResource::collection($history);
    }

    /**
     * POST /api/v1/library/history
     * Lưu / cập nhật tiến độ đọc.
     *
     * Body:
     *   story_id              : required
     *   chapter_id            : nullable
     *   chapter_number        : required
     *   scroll_position       : 0–100 (optional)
     *   reading_time_seconds  : cộng dồn vào tổng (optional)
     */
    public function saveProgress(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'story_id'             => ['required', 'exists:stories,id'],
            'chapter_id'           => ['nullable', 'exists:chapters,id'],
            'chapter_number'       => ['required', 'integer', 'min:1'],
            'scroll_position'      => ['sometimes', 'integer', 'min:0', 'max:100'],
            'reading_time_seconds' => ['sometimes', 'integer', 'min:0'],
        ]);

        $history = ReadingHistory::updateOrCreate(
            ['user_id' => $request->user()->id, 'story_id' => $validated['story_id']],
            [
                'chapter_id'      => $validated['chapter_id'] ?? null,
                'chapter_number'  => $validated['chapter_number'],
                'scroll_position' => $validated['scroll_position'] ?? 0,
                'last_read_at'    => now(),
            ]
        );

        // Cộng dồn thời gian đọc
        if (!empty($validated['reading_time_seconds'])) {
            $history->increment('reading_time_seconds', $validated['reading_time_seconds']);
            $request->user()->increment('total_reading_time', $validated['reading_time_seconds']);
        }

        return response()->json(['message' => 'Tiến độ đã được lưu.']);
    }

    /**
     * DELETE /api/v1/library/history/{storyId}
     */
    public function deleteHistory(Request $request, int $storyId): JsonResponse
    {
        $request->user()
            ->readingHistories()
            ->where('story_id', $storyId)
            ->delete();

        return response()->json(['message' => 'Đã xóa lịch sử đọc.']);
    }
}
