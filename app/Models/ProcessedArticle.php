<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcessedArticle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'link',
        'title',
        'launch_id',
        'content_source_id',
        'target_tg_channel_id',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the launch that this article belongs to.
     */
    public function launch(): BelongsTo
    {
        return $this->belongsTo(Launch::class);
    }

    /**
     * Get the content source that this article belongs to.
     */
    public function contentSource(): BelongsTo
    {
        return $this->belongsTo(ContentSource::class);
    }

    /**
     * Get the target telegram channel that this article belongs to.
     */
    public function targetTgChannel(): BelongsTo
    {
        return $this->belongsTo(TargetTgChannel::class);
    }

    /**
     * Get the posts after OpenAI processing for this article.
     */
    public function postsAfterOpenai(): HasMany
    {
        return $this->hasMany(PostAfterOpenai::class);
    }

    /**
     * Get the production posts that were cloned from this article's AI posts.
     */
    public function productionPosts(): HasManyThrough
    {
        return $this->hasManyThrough(
            PostForProduction::class,
            PostAfterOpenai::class,
            'processed_article_id', // Foreign key on posts_after_openai table
            'post_after_ai_id',     // Foreign key on posts_for_production table
            'id',                   // Local key on processed_articles table
            'id'                    // Local key on posts_after_openai table
        );
    }

    /**
     * Scope for articles by launch.
     */
    public function scopeByLaunch($query, $launchId)
    {
        return $query->where('launch_id', $launchId);
    }

    /**
     * Scope for recent articles.
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}