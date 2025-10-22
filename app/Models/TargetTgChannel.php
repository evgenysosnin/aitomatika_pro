<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TargetTgChannel extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'link',
        'channel_id',
        'is_active',
        'preview_name',
        'preview_description',
        'preview_link',
        'preview_channel_id',
        'preview_is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'preview_is_active' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the content sources for the target telegram channel.
     */
    public function contentSources(): HasMany
    {
        return $this->hasMany(ContentSource::class);
    }

    /**
     * Get the posts for production for this target telegram channel.
     */
    public function postsForProduction(): HasMany
    {
        return $this->hasMany(PostForProduction::class);
    }

    /**
     * Get the posts after OpenAI for this target telegram channel.
     */
    public function postsAfterOpenai(): HasMany
    {
        return $this->hasMany(PostAfterOpenai::class);
    }
}
