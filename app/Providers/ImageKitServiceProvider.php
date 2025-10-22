<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use ImageKit\ImageKit;
use App\Models\Setting;

class ImageKitServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(ImageKit::class, function ($app) {
            $settings = Setting::getInstance();
            
            return new ImageKit(
                $settings->imagekit_public_key,
                $settings->imagekit_private_key,
                $settings->imagekit_endpoint_url ?: env('IMAGEKIT_URL_ENDPOINT', 'https://ik.imagekit.io/your_imagekit_id/')
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
