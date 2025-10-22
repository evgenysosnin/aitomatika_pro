<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostForProduction extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'posts_for_production';

    protected $fillable = [
        'is_draft',
        'creator_user_id',
        'title',
        'content',
        'image_url',
        'image_preview_url',
        'publish_time',
        'published_at',
        'hash_tags',
        'open_ai_prompt',
        'unsplash_keywords',
        'post_after_ai_id',
        'content_source_id',
        'target_tg_channel_id',
    ];

    protected $casts = [
        'is_draft' => 'boolean',
        'publish_time' => 'datetime',
        'published_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the user who created this post.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }

    /**
     * Get the content source that this post belongs to.
     */
    public function contentSource(): BelongsTo
    {
        return $this->belongsTo(ContentSource::class);
    }

    /**
     * Get the target Telegram channel that this post belongs to.
     */
    public function targetTgChannel(): BelongsTo
    {
        return $this->belongsTo(TargetTgChannel::class);
    }

    /**
     * Get the post after AI that this post is based on.
     */
    public function postAfterAi(): BelongsTo
    {
        return $this->belongsTo(PostAfterOpenai::class, 'post_after_ai_id');
    }

    /**
     * Scope for draft posts.
     */
    public function scopeDraft($query)
    {
        return $query->where('is_draft', true);
    }

    /**
     * Scope for published posts.
     */
    public function scopePublished($query)
    {
        return $query->where('is_draft', false);
    }

    /**
     * Scope for posts by creator.
     */
    public function scopeByCreator($query, $userId)
    {
        return $query->where('creator_user_id', $userId);
    }

    /**
     * Scope for scheduled posts.
     */
    public function scopeScheduled($query)
    {
        return $query->whereNotNull('publish_time')->where('is_draft', false);
    }

    /**
     * Scope for immediate posts.
     */
    public function scopeImmediate($query)
    {
        return $query->whereNull('publish_time')->where('is_draft', false);
    }

    /**
     * Check if post can be deleted (only if it's not published yet).
     */
    public function canBeDeleted(): bool
    {
        return $this->published_at === null;
    }
}