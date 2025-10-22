<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function show(): View
    {
        $settings = Setting::getInstance();
        $settings->load('updatedByUser');
        
        return view('settings.show', compact('settings'));
    }

    /**
     * Update the settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // App Settings
            'app_name' => 'required|string|max:255',
            'welcome_message' => 'nullable|string',
            
            // OpenAI Settings
            'openai_api_key' => 'nullable|string',
            'openai_organization_id' => 'nullable|string|max:255',
            
            // Cloudinary Settings
            'cloudinary_cloud_name' => 'nullable|string|max:255',
            'cloudinary_api_key' => 'nullable|string|max:255',
            'cloudinary_api_secret' => 'nullable|string',
            
            // Unsplash Settings
            'unsplash_app_id' => 'nullable|string|max:255',
            'unsplash_access_key' => 'nullable|string|max:255',
            'unsplash_secret_key' => 'nullable|string',
            
            // ImageKit Settings
            'imagekit_public_key' => 'nullable|string|max:255',
            'imagekit_private_key' => 'nullable|string',
            'imagekit_endpoint_url' => 'nullable|url|max:255',
        ]);

        $settings = Setting::getInstance();
        $validated['updated_by_user_id'] = Auth::id();
        
        $settings->update($validated);

        return redirect()->route('settings.show')
            ->with('success', 'Настройки успешно обновлены!');
    }
}
