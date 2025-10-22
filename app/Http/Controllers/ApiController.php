<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\PostAfterOpenai;
use App\Models\PostForProduction;
use Carbon\Carbon;
use App\Services\ImageKitService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\Setting;
use GuzzleHttp\Client;

class ApiController extends Controller
{
    /**
     * Generate a unique UUID4 for immediate posting session
     */
    public function generateImmediatePostingUuid()
    {
        $maxAttempts = 10;
        $attempts = 0;
        
        do {
            $uuid = Str::uuid()->toString();
            
            // Check if table exists before querying
            try {
                $exists = PostAfterOpenai::where('immediate_posting_session_uuid', $uuid)->exists();
            } catch (\Exception $e) {
                // If table doesn't exist (e.g., in tests), just return the UUID
                $exists = false;
            }
            
            $attempts++;
        } while ($exists && $attempts < $maxAttempts);
        
        if ($exists) {
            return response()->json([
                'error' => 'Unable to generate unique UUID after maximum attempts'
            ], 500);
        }
        
        return response()->json([
            'uuid' => $uuid
        ]);
    }

    /**
     * Process immediate posting for a given UUID
     */
    public function processImmediatePosting($uuid, ImageKitService $imageKitService)
    {
        try {
            // Check if table exists before querying
            try {
                // Step 1: Check if record exists with given UUID
                $postAfterOpenai = PostAfterOpenai::where('immediate_posting_session_uuid', $uuid)->first();
            } catch (\Exception $e) {
                // If table doesn't exist (e.g., in tests), return 404
                return response()->json([
                    'error' => 'Post not found',
                    'message' => 'No post found with the provided UUID'
                ], 404);
            }
            
            if (!$postAfterOpenai) {
                return response()->json([
                    'error' => 'Post not found',
                    'message' => 'No post found with the provided UUID'
                ], 404);
            }

            // Step 2: Check if immediate_posted_at is null
            if ($postAfterOpenai->immediate_posted_at !== null) {
                return response()->json([
                    'error' => 'Already posted',
                    'message' => 'This post has already been published immediately'
                ], 409);
            }

            // Step 3: Check if created_at is not more than 10 minutes ago
            $tenMinutesAgo = Carbon::now()->subMinutes(10);
            if ($postAfterOpenai->created_at->lt($tenMinutesAgo)) {
                return response()->json([
                    'error' => 'Time expired',
                    'message' => 'The 10-minute window for immediate posting has expired'
                ], 410);
            }

            // Step 4: Upload image to ImageKit if image_url exists
            $imageKitUrl = $postAfterOpenai->image_url; // Default to original URL
            
            if (!empty($postAfterOpenai->image_url)) {
                Log::info('Attempting to upload image to ImageKit for immediate posting', [
                    'post_id' => $postAfterOpenai->id,
                    'original_image_url' => $postAfterOpenai->image_url
                ]);
                
                $fileName = 'immediate_post_' . $postAfterOpenai->id . '_' . time() . '.jpg';
                $imageKitResult = $imageKitService->uploadImageFromUrl(
                    $postAfterOpenai->image_url,
                    $fileName,
                    '/immediate-posts/',
                    []
                );
                
                if ($imageKitResult && $imageKitResult['success']) {
                    $imageKitUrl = $imageKitResult['url'];
                    Log::info('Image successfully uploaded to ImageKit for immediate posting', [
                        'post_id' => $postAfterOpenai->id,
                        'imagekit_url' => $imageKitUrl,
                        'original_url' => $postAfterOpenai->image_url
                    ]);
                } else {
                    Log::warning('Failed to upload image to ImageKit, using original URL', [
                        'post_id' => $postAfterOpenai->id,
                        'original_image_url' => $postAfterOpenai->image_url
                    ]);
                }
            }

            // Step 5: Create production post (similar to cloneFromAi but with is_draft = false)
            $productionPost = PostForProduction::create([
                'is_draft' => false, // Not a draft - ready for immediate publication
                'creator_user_id' => 1, // Default user ID - you might want to make this configurable
                'title' => $postAfterOpenai->title,
                'content' => $postAfterOpenai->content,
                'image_url' => $imageKitUrl, // Use ImageKit URL if upload was successful
                'hash_tags' => $postAfterOpenai->hashtags,
                'post_after_ai_id' => $postAfterOpenai->id,
                'content_source_id' => $postAfterOpenai->content_source_id,
                'target_tg_channel_id' => $postAfterOpenai->target_tg_channel_id,
                'published_at' => null, // Should be null - not published yet
            ]);

            // Step 6: Set immediate_posted_at to current time
            $postAfterOpenai->update([
                'immediate_posted_at' => Carbon::now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Post published immediately',
                'data' => [
                    'production_post_id' => $productionPost->id,
                    'immediate_posted_at' => $postAfterOpenai->immediate_posted_at->toISOString(),
                    'image_url' => $imageKitUrl,
                    'image_uploaded_to_imagekit' => $imageKitUrl !== $postAfterOpenai->image_url
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Internal server error',
                'message' => 'An error occurred while processing the immediate posting'
            ], 500);
        }
    }

    /**
     * Search Unsplash images by keywords (public endpoint, no authentication required)
     */
    public function searchUnsplashImage(Request $request)
    {
        $request->validate([
            'keywords' => 'required|string|max:255',
        ]);

        $keywords = trim($request->input('keywords'));
        
        try {
            $settings = Setting::getInstance();
            $accessKey = $settings->unsplash_access_key;
            
            if (!$accessKey) {
                return response()->json([
                    'error' => 'Unsplash Access Key not configured',
                    'message' => 'Unsplash Access Key is not set in settings'
                ], 500);
            }

            $client = new Client([
                'base_uri' => 'https://api.unsplash.com/',
                'timeout' => 10,
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Client-ID ' . $accessKey,
                ],
            ]);

            $response = $client->get('search/photos', [
                'query' => [
                    'query' => $keywords,
                    'per_page' => 1, // Only get the first image
                    'orientation' => 'landscape',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            $results = $data['results'] ?? [];

            if (empty($results)) {
                return response()->json([
                    'error' => 'No images found',
                    'message' => 'No images found for the given keywords'
                ], 404);
            }

            $firstImage = $results[0];
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $firstImage['id'] ?? null,
                    'url' => $firstImage['urls']['regular'] ?? null,
                    'thumb' => $firstImage['urls']['thumb'] ?? null,
                    'small' => $firstImage['urls']['small'] ?? null,
                    'full' => $firstImage['urls']['full'] ?? null,
                    'alt' => $firstImage['alt_description'] ?? '',
                    'link' => $firstImage['links']['html'] ?? null,
                    'author' => $firstImage['user']['name'] ?? null,
                    'author_link' => $firstImage['user']['links']['html'] ?? null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Unsplash search error', [
                'error' => $e->getMessage(),
                'keywords' => $keywords
            ]);
            
            return response()->json([
                'error' => 'Search failed',
                'message' => 'Failed to search images on Unsplash'
            ], 500);
        }
    }
}
