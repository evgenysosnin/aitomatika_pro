<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostAfterOpenai extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'posts_after_openai';

    protected $fillable = [
        'processed_article_id',
        'role',
        'title',
        'content',
        'finish_reason',
        'launch_id',
        'photo_keywords',
        'image_url',
        'brand',
        'adv_eval',
        'hashtags',
        'immediate_posting_session_uuid',
        'immediate_posted_at',
        'content_source_id',
        'target_tg_channel_id',
    ];

    protected $casts = [
        'adv_eval' => 'integer',
        'deleted_at' => 'datetime',
        'immediate_posted_at' => 'datetime',
    ];

    /**
     * Get the processed article that this post belongs to.
     */
    public function processedArticle(): BelongsTo
    {
        return $this->belongsTo(ProcessedArticle::class);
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
     * Get the launch that this post belongs to.
     */
    public function launch(): BelongsTo
    {
        return $this->belongsTo(Launch::class);
    }

    /**
     * Get the production posts created from this AI post.
     */
    public function productionPosts(): HasMany
    {
        return $this->hasMany(PostForProduction::class, 'post_after_ai_id');
    }

    /**
     * Scope for posts by role.
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope for posts by finish reason.
     */
    public function scopeByFinishReason($query, $reason)
    {
        return $query->where('finish_reason', $reason);
    }

    /**
     * Scope for posts by brand.
     */
    public function scopeByBrand($query, $brand)
    {
        return $query->where('brand', $brand);
    }

    /**
     * Scope for posts by launch.
     */
    public function scopeByLaunch($query, $launchId)
    {
        return $query->where('launch_id', $launchId);
    }

    /**
     * Scope for recent posts.
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}