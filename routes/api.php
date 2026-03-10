<?php
/**
 * API Routes - Phiên bản V1
 *
 * Cấu trúc:
 * - apiResource: dùng cho Stories (index/show) và Genres (index)
 * - Nested resource: stories/{story}/chapters dùng apiResource lồng nhau
 * - Custom routes: library, auth, user/profile
 *
 * Route Model Binding:
 * - {story}  → Story::where('slug', ...) (nhờ getRouteKeyName = 'slug')
 * - {genre}  → Genre::where('slug', ...) (nhờ getRouteKeyName = 'slug')
 * - {chapterNumber} là int thuần, không phải model binding
 */

use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Auth\GuestController;
use App\Http\Controllers\Api\V1\Chapter\ChapterController;
use App\Http\Controllers\Api\V1\Genre\GenreController;
use App\Http\Controllers\Api\V1\Library\LibraryController;
use App\Http\Controllers\Api\V1\Story\StoryController;
use App\Http\Controllers\Api\V1\Sync\SyncController;
use App\Http\Controllers\Api\V1\User\UserController;
use App\Http\Middleware\CheckSyncApiKey;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // ── Sync Data from Crawler ────────────────────────────────────
    Route::middleware([CheckSyncApiKey::class])->prefix('sync')->group(function () {
        Route::post('/story',   [SyncController::class, 'syncStory']);
        Route::post('/chapter', [SyncController::class, 'syncChapter']);
    });

    // ── Guest Session (Device App ID) ─────────────────────────────
    Route::post('/init-guest', [GuestController::class, 'initGuest']);

    // ── Auth (không phải resource) ────────────────────────────────
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login',    [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me',      [AuthController::class, 'me']);
        });
    });

    // ── Truy cập công khai có gắn Guest Token ─────────────────────
    Route::middleware(['guest.token'])->group(function () {
        // Public: Stories
        Route::apiResource('stories', StoryController::class)->only(['index', 'show']);

        // Chapters
        Route::prefix('stories/{story}/chapters')->group(function () {
            Route::get('/',                 [ChapterController::class, 'index']);
            Route::get('/{chapterNumber}',  [ChapterController::class, 'show'])->whereNumber('chapterNumber');
        });

        // Public: Genres
        Route::apiResource('genres', GenreController::class)->only(['index']);
        Route::get('genres/{genre}/stories', [GenreController::class, 'stories']);
    });

    // ── Auth Required ─────────────────────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {

        // Hồ sơ cá nhân
        Route::get('user/profile',         [UserController::class, 'profile']);
        Route::put('user/profile',         [UserController::class, 'update']);

        // Cài đặt giao diện đọc
        Route::get('user/reading-setting', [UserController::class, 'readingSetting']);
        Route::put('user/reading-setting', [UserController::class, 'updateReadingSetting']);

        // Tủ sách (Bookmark)
        Route::get( 'library/bookmarks',           [LibraryController::class, 'bookmarks']);
        Route::post('library/bookmarks/{storyId}', [LibraryController::class, 'toggleBookmark'])
            ->whereNumber('storyId');

        // Lịch sử đọc
        Route::get(   'library/history',           [LibraryController::class, 'history']);
        Route::post(  'library/history',           [LibraryController::class, 'saveProgress']);
        Route::delete('library/history/{storyId}', [LibraryController::class, 'deleteHistory'])
            ->whereNumber('storyId');
    });
});
