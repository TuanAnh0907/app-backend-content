<?php

namespace App\Http\Controllers\Api\V1\Sync;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SyncController extends Controller
{
    /**
     * Nhận dữ liệu truyện từ Crawler và lưu vào DB backend (update hoặc create mới theo slug)
     */
    public function syncStory(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string',
            'slug'        => 'required|string',
            'author'      => 'nullable|string',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|string',
            'status'      => 'required|integer',  // 0, 1, 2, 3...
        ]);

        $story = Story::updateOrCreate(
            ['slug' => $validated['slug']],
            [
                'title'       => $validated['title'],
                'author'      => $validated['author'] ?? 'Đang cập nhật',
                'description' => $validated['description'] ?? '',
                'cover_image' => $validated['cover_image'],
                // Chuyển đổi status sang backend nếu cần, tạm thời map trực tiếp. (Giả sử enum khớp)
                'status'      => $validated['status'], 
            ]
        );

        return response()->json([
            'message' => 'Story synced successfully',
            'story_id' => $story->id,
            'slug' => $story->slug
        ]);
    }

    /**
     * Nhận dữ liệu chương từ Crawler, map về Story ID và tạo/update Chapter
     */
    public function syncChapter(Request $request)
    {
        $validated = $request->validate([
            'story_slug'     => 'required|string|exists:stories,slug',
            'chapter_number' => 'required|integer',
            'title'          => 'nullable|string',
            'content_path'   => 'required|string',
            'word_count'     => 'nullable|integer',
        ]);

        $story = Story::where('slug', $validated['story_slug'])->firstOrFail();

        $chapter = Chapter::updateOrCreate(
            [
                'story_id'       => $story->id,
                'chapter_number' => $validated['chapter_number'],
            ],
            [
                'title'          => $validated['title'],
                'content_path'   => $validated['content_path'],
                'word_count'     => $validated['word_count'] ?? 0,
            ]
        );

        // Cập nhật last_chapter_at cho story
        $story->update([
            'last_chapter_at' => now(),
            'chapter_count' => $story->chapters()->count(),
        ]);

        return response()->json([
            'message' => 'Chapter synced successfully',
            'chapter_id' => $chapter->id
        ]);
    }
}
