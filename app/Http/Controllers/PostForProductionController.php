<?php

namespace App\Http\Controllers;

use App\Models\PostForProduction;
use App\Models\PostAfterOpenai;
use App\Models\TargetTgChannel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use GuzzleHttp\Client;
use App\Models\Setting;
use App\Services\ImageKitService;

class PostForProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PostForProduction::with(['creator', 'postAfterAi.processedArticle', 'targetTgChannel'])
            ->orderBy('created_at', 'desc');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'draft') {
                $query->where('is_draft', true);
            } elseif ($request->status === 'pending') {
                $query->where('is_draft', false)->whereNull('published_at');
            } elseif ($request->status === 'published') {
                $query->where('is_draft', false)->whereNotNull('published_at');
            }
        }
        
        // Filter by creator (only show user's own posts)
        $query->where('creator_user_id', Auth::id());
        
        $posts = $query->paginate(15);
        
        return view('posts.index', compact('posts'));
    }

    /**
     * Store a newly created post.
     */
    public function store(Request $request)
    {
        // Create new empty post
        $post = PostForProduction::create([
            'is_draft' => true, // Always start as draft
            'creator_user_id' => Auth::id(),
            'title' => 'Новый пост',
            'content' => 'Введите содержимое поста...',
            'image_url' => null,
            'hash_tags' => null,
            'publish_time' => null,
        ]);

        return redirect()->route('posts.edit', $post)
            ->with('success', 'Новый пост создан. Вы можете отредактировать его содержимое.');
    }

    /**
     * Clone a post from AI processing and create a new production post.
     */
    public function cloneFromAi(Request $request, PostAfterOpenai $postAfterAi)
    {
        // Create new production post based on AI post
        $productionPost = PostForProduction::create([
            'is_draft' => true, // Always start as draft
            'creator_user_id' => Auth::id(),
            'title' => $postAfterAi->title,
            'content' => $postAfterAi->content,
            'image_url' => $postAfterAi->image_url,
            'hash_tags' => $postAfterAi->hashtags,
            'post_after_ai_id' => $postAfterAi->id,
            'content_source_id' => $postAfterAi->content_source_id,
            'target_tg_channel_id' => $postAfterAi->target_tg_channel_id,
        ]);

        return redirect()->route('posts.edit', $productionPost)
            ->with('success', 'Пост успешно клонирован и готов к редактированию.');
    }

    /**
     * Show the form for editing the specified post.
     */
    public function edit(PostForProduction $post)
    {
        // Check if user can edit this post
        if ($post->creator_user_id !== Auth::id()) {
            abort(403, 'У вас нет прав для редактирования этого поста.');
        }

        // Load the contentSource relationship
        $post->load('contentSource.targetTgChannel');
        
        // Get all active channels for the dropdown
        $channels = TargetTgChannel::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('posts.edit', compact('post', 'channels'));
    }

    /**
     * Update the specified post.
     */
    public function update(Request $request, PostForProduction $post)
    {
        // Check if user can edit this post
        if ($post->creator_user_id !== Auth::id()) {
            abort(403, 'У вас нет прав для редактирования этого поста.');
        }

        // Check if post is already published
        if ($post->published_at) {
            return redirect()->route('posts.edit', $post)
                ->with('error', 'Нельзя редактировать уже опубликованный пост.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image_url' => 'nullable|url',
            'image_preview_url' => 'nullable|url',
            'hash_tags' => 'nullable|string|max:255',
            'open_ai_prompt' => 'nullable|string',
            'unsplash_keywords' => 'nullable|string|max:255',
            'publish_time' => 'nullable|date|after:now',
            'is_draft' => 'boolean',
            'target_tg_channel_id' => 'nullable|exists:target_tg_channels,id',
        ]);

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'image_url' => $request->image_url,
            'image_preview_url' => $request->image_preview_url,
            'hash_tags' => $request->hash_tags,
            'open_ai_prompt' => $request->open_ai_prompt,
            'unsplash_keywords' => $request->unsplash_keywords,
            'publish_time' => $request->publish_time,
            'is_draft' => $request->boolean('is_draft'),
            'target_tg_channel_id' => $request->target_tg_channel_id,
        ]);

        return redirect()->route('posts.edit', $post)
            ->with('success', 'Пост успешно обновлен.');
    }

    /**
     * Generate image prompt from post text via OpenAI
     */
    public function generatePromptByText(Request $request, PostForProduction $post)
    {
        if ($post->creator_user_id !== Auth::id()) {
            abort(403, 'У вас нет прав для этой операции.');
        }

        try {
            /** @var \OpenAI\Contracts\Client $client */
            $client = app('openai.client');

            $systemPrompt = 'Ты - профессиональный промт инженер. Прочитай текст статьи и создай промт для DALL-E для генерации изображения максимально соответсвующей статье по смыслу, стилю. Укажи в промте технические детали какая камера используется и какими настройками. Опирайся на лучшие практики создания промтов реалистичных изображений';

            $content = $post->content ?? '';

            $response = $client->chat()->create([
                'model' => 'gpt-4o',
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $content],
                ],
                'temperature' => 0.7,
            ]);

            $text = trim($response->choices[0]->message->content ?? '');

            return response()->json([
                'prompt' => $text,
            ]);
        } catch (\Throwable $e) {
            Log::error('OpenAI prompt generation error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Не удалось сгенерировать промт'], 500);
        }
    }

    /**
     * Generate image prompt from post hashtags via OpenAI
     */
    public function generatePromptByHashtags(Request $request, PostForProduction $post)
    {
        if ($post->creator_user_id !== Auth::id()) {
            abort(403, 'У вас нет прав для этой операции.');
        }

        try {
            /** @var \OpenAI\Contracts\Client $client */
            $client = app('openai.client');

            $systemPrompt = 'Ты - профессиональный промт инженер. Прочитай хештеги для статьи и создай промт для DALL-E для генерации изображения максимально соответсвующей статье по смыслу, стилю. Укажи в промте технические детали какая камера используется и какими настройками. Опирайся на лучшие практики создания промтов реалистичных изображений';

            $hashtags = $post->hash_tags ?? '';

            $response = $client->chat()->create([
                'model' => 'gpt-4o',
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $hashtags],
                ],
                'temperature' => 0.7,
            ]);

            $text = trim($response->choices[0]->message->content ?? '');

            return response()->json([
                'prompt' => $text,
            ]);
        } catch (\Throwable $e) {
            Log::error('OpenAI prompt generation error (hashtags)', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Не удалось сгенерировать промт'], 500);
        }
    }

    /**
     * Generate image using DALL-E and store preview URL
     */
    public function generateImage(Request $request, PostForProduction $post)
    {
        if ($post->creator_user_id !== Auth::id()) {
            abort(403, 'У вас нет прав для этой операции.');
        }

        $prompt = $request->input('prompt');
        if (!$prompt) {
            return response()->json(['message' => 'Промт пустой'], 422);
        }

        try {
            /** @var \OpenAI\Contracts\Client $client */
            $client = app('openai.client');

            $response = $client->images()->create([
                'model' => 'dall-e-3',
                'prompt' => $prompt,
                'size' => '1024x1024',
            ]);

            $url = $response->data[0]->url ?? null;
            if (!$url) {
                return response()->json(['message' => 'Не удалось получить ссылку на изображение'], 500);
            }

            $post->update(['image_preview_url' => $url]);

            return response()->json(['image_preview_url' => $url]);
        } catch (\Throwable $e) {
            Log::error('OpenAI image generation error', ['error' => $e->getMessage()]);
            return response()->json([
                'message' => 'Не удалось сгенерировать изображение',
                'details' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Search Unsplash images by keywords
     */
    public function searchUnsplash(Request $request, PostForProduction $post)
    {
        if ($post->creator_user_id !== Auth::id()) {
            abort(403, 'У вас нет прав для этой операции.');
        }

        $keywords = trim($request->input('keywords', $post->unsplash_keywords ?? ''));
        if ($keywords === '') {
            return response()->json(['message' => 'Ключевые слова пустые'], 422);
        }

        try {
            $settings = Setting::getInstance();
            $accessKey = $settings->unsplash_access_key;
            if (!$accessKey) {
                return response()->json(['message' => 'Unsplash Access Key не задан в настройках'], 500);
            }

            $client = new Client([
                'base_uri' => 'https://api.unsplash.com/',
                'timeout' => 10,
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Client-ID ' . $accessKey,
                ],
            ]);

            $resp = $client->get('search/photos', [
                'query' => [
                    'query' => $keywords,
                    'per_page' => 12,
                    'orientation' => 'landscape',
                ],
            ]);
            $data = json_decode($resp->getBody()->getContents(), true);
            $results = $data['results'] ?? [];
            $images = array_map(function($item) {
                return [
                    'id' => $item['id'] ?? null,
                    'thumb' => $item['urls']['thumb'] ?? null,
                    'small' => $item['urls']['small'] ?? null,
                    'regular' => $item['urls']['regular'] ?? null,
                    'full' => $item['urls']['full'] ?? null,
                    'alt' => $item['alt_description'] ?? '',
                    'link' => $item['links']['html'] ?? null,
                    'author' => $item['user']['name'] ?? null,
                    'author_link' => $item['user']['links']['html'] ?? null,
                ];
            }, $results);

            return response()->json(['images' => $images]);
        } catch (\Throwable $e) {
            Log::error('Unsplash search error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Не удалось выполнить поиск изображений'], 500);
        }
    }

    /**
     * Upload image directly to ImageKit with transformations for post.
     */
    public function uploadImageToImageKit(Request $request, PostForProduction $post, ImageKitService $imageKitService)
    {
        Log::info('ImageKit upload request received', [
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'has_file' => $request->hasFile('image')
        ]);

        // Check if user can edit this post
        if ($post->creator_user_id !== Auth::id()) {
            return response()->json(['message' => 'У вас нет прав для редактирования этого поста.'], 403);
        }

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240', // 10MB max
        ]);

        try {
            $file = $request->file('image');
            
            // Upload to ImageKit directly (no need for temporary storage)
            $uploadOptions = [
                'fileName' => 'post_' . $post->id . '_' . time() . '.jpg',
            ];

            Log::info('Uploading file to ImageKit', [
                'original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType()
            ]);

            $result = $imageKitService->uploadImage($file, '/posts/', $uploadOptions);

            if ($result && $result['success']) {
                // Generate optimized URL with transformations
                $filePath = $result['filePath'] ?? $result['name'] ?? null;
                
                if (!$filePath) {
                    Log::error('No filePath in ImageKit response', ['response' => $result]);
                    return response()->json([
                        'success' => false,
                        'message' => 'Ошибка: не получен путь к файлу от ImageKit'
                    ], 500);
                }
                
                $optimizedUrl = $imageKitService->getTransformedUrl($filePath, [
                    'format' => 'jpg',
                    'quality' => 85,
                    'height' => 1200,
                    'width' => 1200,
                    'crop' => 'maintain_ratio'
                ]);

                Log::info('Image uploaded to ImageKit for post', [
                    'post_id' => $post->id,
                    'fileId' => $result['fileId'] ?? null,
                    'url' => $optimizedUrl,
                    'fileName' => $file->getClientOriginalName()
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Изображение успешно загружено и оптимизировано',
                    'data' => [
                        'fileId' => $result['fileId'] ?? null,
                        'url' => $optimizedUrl,
                        'originalUrl' => $result['url'] ?? null,
                        'name' => $result['name'] ?? null,
                        'size' => $result['size'] ?? null,
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Ошибка при загрузке изображения на ImageKit'
            ], 500);

        } catch (\Exception $e) {
            Log::error('ImageKit upload error for post', [
                'post_id' => $post->id,
                'error' => $e->getMessage(),
                'fileName' => $file->getClientOriginalName() ?? 'unknown'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Произошла ошибка при загрузке изображения: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete the specified post (only if it's a draft).
     */
    public function destroy(PostForProduction $post)
    {
        // Check if user can delete this post
        if ($post->creator_user_id !== Auth::id()) {
            abort(403, 'У вас нет прав для удаления этого поста.');
        }

        // Check if post can be deleted (only drafts)
        if (!$post->canBeDeleted()) {
            return redirect()->back()
                ->with('error', 'Можно удалять только черновики.');
        }

        $post->delete();

        return redirect()->back()
            ->with('success', 'Пост успешно удален.');
    }
}