<?php
/**
 * Controller: StoryController
 *
 * Dùng Route Model Binding: {story} tự động resolve theo slug
 * (nhờ Story::getRouteKeyName() = 'slug')
 *
 * Trả về StoryResource thay vì raw model để kiểm soát JSON output.
 */

namespace App\Http\Controllers\Api\V1\Story;

use App\Enums\StoryStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\Story\StoryResource;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StoryController extends Controller
{
    /**
     * GET /api/v1/stories
     * Danh sách truyện có lọc, tìm kiếm và phân trang.
     *
     * Query params:
     *   search      : Tìm theo tên / tác giả
     *   status      : 0|1|2  (StoryStatus integer)
     *   is_hot      : 1/true
     *   is_featured : 1/true
     *   genre_id    : ID thể loại
     *   sort_by     : last_chapter_at|view_count|created_at|follow_count|rating
     *   per_page    : max 50
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Story::query()->with('genres');

        // Tìm kiếm theo tên hoặc tác giả
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Lọc theo status (integer)
        if ($request->has('status') && $request->get('status') !== null) {
            $status = (int) $request->get('status');
            if (StoryStatus::hasValue($status)) {
                $query->where('status', $status);
            }
        }

        if ($request->boolean('is_hot'))      { $query->hot(); }
        if ($request->boolean('is_featured')) { $query->featured(); }

        if ($genreId = $request->get('genre_id')) {
            $query->whereHas('genres', fn($q) => $q->where('genres.id', $genreId));
        }

        $sortBy       = $request->get('sort_by', 'last_chapter_at');
        $allowedSorts = ['last_chapter_at', 'view_count', 'created_at', 'follow_count', 'rating'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderByDesc($sortBy);
        }

        $perPage = min((int) $request->get('per_page', 20), 50);

        return StoryResource::collection($query->paginate($perPage));
    }

    /**
     * GET /api/v1/stories/{story}
     * Chi tiết một bộ truyện — {story} tự bind theo slug.
     * Tăng view_count mỗi lần gọi.
     */
    public function show(Request $request, Story $story): StoryResource
    {
        $story->load('genres');
        $story->increment('view_count');

        // Gắn is_bookmarked nếu user đã đăng nhập
        if ($user = $request->user()) {
            $story->is_bookmarked = $story->bookmarks()
                ->where('user_id', $user->id)
                ->exists();
        }

        return new StoryResource($story);
    }
}
