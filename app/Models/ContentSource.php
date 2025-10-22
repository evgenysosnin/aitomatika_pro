<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentSource extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'target_tg_channel_id',
        'name',
        'link',
        'type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the target telegram channel that owns the content source.
     */
    public function targetTgChannel(): BelongsTo
    {
        return $this->belongsTo(TargetTgChannel::class);
    }

    /**
     * Get the processed articles from this content source.
     */
    public function processedArticles(): HasMany
    {
        return $this->hasMany(ProcessedArticle::class);
    }

    /**
     * Get the posts after OpenAI from this content source.
     */
    public function postsAfterOpenai(): HasMany
    {
        return $this->hasMany(PostAfterOpenai::class);
    }

    /**
     * Get the posts for production from this content source.
     */
    public function postsForProduction(): HasMany
    {
        return $this->hasMany(PostForProduction::class);
    }

    /**
     * Get the human-readable type name.
     */
    public function getTypeNameAttribute(): string
    {
        return config('content_sources.types.' . $this->type, $this->type);
    }
}
