<?php
/**
 * Controller: GenreController
 *
 * Dùng Route Model Binding: {genre} tự bind theo slug
 * (nhờ Genre::getRouteKeyName() = 'slug')
 *
 * Trả về GenreResource / StoryResource thay vì raw model.
 */

namespace App\Http\Controllers\Api\V1\Genre;

use App\Enums\StoryStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\Genre\GenreResource;
use App\Http\Resources\Story\StoryResource;
use App\Models\Genre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GenreController extends Controller
{
    /**
     * GET /api/v1/genres
     * Danh sách tất cả thể loại kèm số truyện.
     */
    public function index(): AnonymousResourceCollection
    {
        $genres = Genre::select(['id', 'name', 'slug', 'description', 'story_count'])
            ->orderBy('name')
            ->get();

        return GenreResource::collection($genres);
    }

    /**
     * GET /api/v1/genres/{genre}/stories
     * Danh sách truyện theo thể loại.
     * {genre} tự bind theo slug.
     *
     * Query params:
     *   status   : 0|1|2 (StoryStatus integer)
     *   sort_by  : view_count|last_chapter_at|follow_count|rating
     *   per_page : max 50
     */
    public function stories(Request $request, Genre $genre): JsonResponse
    {
        $perPage = min((int) $request->get('per_page', 20), 50);
        $sortBy  = in_array($request->get('sort_by'), ['view_count', 'last_chapter_at', 'follow_count', 'rating'])
            ? $request->get('sort_by')
            : 'last_chapter_at';

        $stories = $genre->stories()
            ->with('genres')
            ->when(
                $request->has('status') && StoryStatus::hasValue((int) $request->get('status')),
                fn($q) => $q->where('status', (int) $request->get('status'))
            )
            ->orderByDesc($sortBy)
            ->paginate($perPage);

        return response()->json([
            'genre'   => new GenreResource($genre),
            'stories' => StoryResource::collection($stories),
        ]);
    }
}
