<?php
/**
 * Controller: ChapterController
 *
 * Dùng Route Model Binding: {story} → bind Story theo slug.
 * Chapter KHÔNG dùng model binding vì tìm bằng chapter_number (không phải id).
 *
 * Trả về ChapterListResource (list) và ChapterResource (detail).
 */

namespace App\Http\Controllers\Api\V1\Chapter;

use App\Http\Controllers\Controller;
use App\Http\Resources\Chapter\ChapterListResource;
use App\Http\Resources\Chapter\ChapterResource;
use App\Http\Resources\Story\StoryResource;
use App\Models\Chapter;
use App\Models\Story;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ChapterController extends Controller
{
    /**
     * GET /api/v1/stories/{story}/chapters
     * Danh sách chương (metadata, không có content).
     *
     * Query params:
     *   sort     : asc (mặc định) | desc
     *   per_page : max 200
     */
    public function index(Request $request, Story $story): AnonymousResourceCollection
    {
        $sort    = $request->get('sort', 'asc') === 'desc' ? 'desc' : 'asc';
        $perPage = min((int) $request->get('per_page', 50), 200);

        $chapters = Chapter::where('story_id', $story->id)
            ->whereNull('deleted_at')
            ->where(fn($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->orderBy('chapter_number', $sort)
            ->paginate($perPage);

        return ChapterListResource::collection($chapters);
    }

    /**
     * GET /api/v1/stories/{story}/chapters/{chapterNumber}
     * Nội dung đầy đủ một chương + điều hướng prev/next.
     *
     * {story} bind theo slug | {chapterNumber} là số nguyên.
     */
    public function show(Request $request, Story $story, int $chapterNumber): JsonResponse
    {
        $chapter = Chapter::where('story_id', $story->id)
            ->where('chapter_number', $chapterNumber)
            ->whereNull('deleted_at')
            ->where(fn($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->firstOrFail();

        // Tăng view cho chương và truyện
        $chapter->increment('view_count');
        $story->increment('view_count');

        // Điều hướng
        $prevChapter = Chapter::where('story_id', $story->id)
            ->where('chapter_number', '<', $chapterNumber)
            ->orderByDesc('chapter_number')
            ->select(['id', 'chapter_number', 'title'])
            ->first();

        $nextChapter = Chapter::where('story_id', $story->id)
            ->where('chapter_number', '>', $chapterNumber)
            ->orderBy('chapter_number')
            ->select(['id', 'chapter_number', 'title'])
            ->first();

        return response()->json([
            'story'        => new StoryResource($story->load('genres')),
            'chapter'      => new ChapterResource($chapter),
            'prev_chapter' => $prevChapter,
            'next_chapter' => $nextChapter,
        ]);
    }
}
