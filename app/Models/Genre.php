<?php
/**
 * Model: Genre (Thể loại truyện)
 * Quản lý các thể loại như: Tiên Hiệp, Huyền Huyễn, Đô Thị...
 * Relationship với Story thông qua bảng pivot story_genre.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Genre extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'story_count'];

    /** Route Model Binding dùng 'slug' thay vì 'id' */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function stories(): BelongsToMany
    {
        return $this->belongsToMany(Story::class, 'story_genre');
    }
}
