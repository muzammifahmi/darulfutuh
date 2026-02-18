<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'content',
        'category',
        'image',
        'excerpt',
        'likes',
        'comments',
        'views',
        'user_id',
        'published',
        'published_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Get the user that owns the article.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function discussion()
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id')->latest();
    }
    
    public function allComments()
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions()
    {
        return $this->hasMany(Like::class);
    }
    
    public function isLikedBy(?User $user)
    {
        if ($user) {
            return $this->reactions()->where('user_id', $user->id)->exists();
        }
        
        return $this->reactions()->where('ip_address', request()->ip())->whereNull('user_id')->exists();
    }

    /**
     * Generate slug from title.
     */
    public static function generateSlug(string $title): string
    {
        $slug = str($title)->slug('-');
        $count = static::where('slug', 'like', "{$slug}%")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }
}
