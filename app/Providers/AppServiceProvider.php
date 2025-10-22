<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use OpenAI as OpenAIClient;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind OpenAI client using credentials from settings table
        $this->app->singleton('openai.client', function () {
            $settings = Setting::getInstance();
            $factory = OpenAIClient::factory();

            if (!empty($settings->openai_api_key)) {
                $factory = $factory->withApiKey($settings->openai_api_key);
            }

            if (!empty($settings->openai_organization_id)) {
                $factory = $factory->withOrganization($settings->openai_organization_id);
            }

            return $factory->make();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
