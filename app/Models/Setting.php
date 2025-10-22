<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    protected $fillable = [
        'app_name',
        'welcome_message',
        'updated_by_user_id',
        'openai_api_key',
        'openai_organization_id',
        'cloudinary_cloud_name',
        'cloudinary_api_key',
        'cloudinary_api_secret',
        'unsplash_app_id',
        'unsplash_access_key',
        'unsplash_secret_key',
        'imagekit_public_key',
        'imagekit_private_key',
        'imagekit_endpoint_url',
    ];

    protected $casts = [
        'updated_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * Get the user who last updated the settings.
     */
    public function updatedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }

    /**
     * Get the first (and only) settings record, creating it if it doesn't exist.
     */
    public static function getInstance(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'app_name' => 'Админ панель',
                'welcome_message' => 'Добро пожаловать в систему управления!',
            ]
        );
    }
}
