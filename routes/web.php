<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProcessedArticleController;
use App\Http\Controllers\PostForProductionController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\TargetTgChannelController;
use App\Http\Controllers\ContentSourceController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/example', function () {
    return view('example');
});

// Public API routes (no authentication required)
Route::get('/api/generate-immediate-posting-uuid', [ApiController::class, 'generateImmediatePostingUuid'])->name('api.generate_immediate_posting_uuid');
Route::get('/api/immediate-posting/{uuid}', [ApiController::class, 'processImmediatePosting'])->name('api.immediate_posting');
Route::get('/api/unsplash-search', [ApiController::class, 'searchUnsplashImage'])->name('api.unsplash_search');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth', 'user.not.deleted'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/test-tabler', function () {
        return view('test-tabler');
    })->name('test-tabler');
    Route::get('/processed_articles', [ProcessedArticleController::class, 'index'])->name('processed_articles.index');
    Route::get('/processed_articles/{processedArticle}', [ProcessedArticleController::class, 'show'])->name('processed_articles.show');
    Route::delete('/processed_articles/{processedArticle}', [ProcessedArticleController::class, 'deleteProcessedArticle'])->name('processed_articles.delete');
    
    // Target Telegram Channels routes
    Route::resource('target-channels', TargetTgChannelController::class);
    
    // Content Sources routes
    Route::get('target-channels/{target_channel}/content-sources', [ContentSourceController::class, 'index'])->name('content-sources.index');
    Route::post('target-channels/{target_channel}/content-sources', [ContentSourceController::class, 'store'])->name('content-sources.store');
    Route::get('content-sources/{content_source}/edit', [ContentSourceController::class, 'edit'])->name('content-sources.edit');
    Route::put('content-sources/{content_source}', [ContentSourceController::class, 'update'])->name('content-sources.update');
    Route::delete('content-sources/{content_source}', [ContentSourceController::class, 'destroy'])->name('content-sources.destroy');
    
    // Post for production routes
    Route::get('/posts', [PostForProductionController::class, 'index'])->name('posts.index');
    Route::post('/posts', [PostForProductionController::class, 'store'])->name('posts.store');
    Route::post('/posts/clone-from-ai/{postAfterAi}', [PostForProductionController::class, 'cloneFromAi'])->name('posts.clone_from_ai');
    Route::get('/posts/{post}/edit', [PostForProductionController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostForProductionController::class, 'update'])->name('posts.update');
    Route::post('/posts/{post}/generate-prompt-by-text', [PostForProductionController::class, 'generatePromptByText'])->name('posts.generate_prompt_by_text');
    Route::post('/posts/{post}/generate-prompt-by-hashtags', [PostForProductionController::class, 'generatePromptByHashtags'])->name('posts.generate_prompt_by_hashtags');
    Route::post('/posts/{post}/generate-image', [PostForProductionController::class, 'generateImage'])->name('posts.generate_image');
    Route::post('/posts/{post}/unsplash-search', [PostForProductionController::class, 'searchUnsplash'])->name('posts.unsplash_search');
    Route::post('/posts/{post}/upload-imagekit', [PostForProductionController::class, 'uploadImageToImageKit'])->name('posts.upload_imagekit');
    Route::delete('/posts/{post}', [PostForProductionController::class, 'destroy'])->name('posts.destroy');
    
    // User settings routes
    Route::get('/user/settings', [UserController::class, 'settings'])->name('user.settings');
    Route::put('/user/settings', [UserController::class, 'updateSettings'])->name('user.settings.update');
    
    // Settings routes (admin only)
    Route::middleware('admin')->group(function () {
        Route::get('/settings', [SettingsController::class, 'show'])->name('settings.show');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });
    
    
    // Admin only routes
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/users-deleted', [UserController::class, 'deleted'])->name('users.deleted');
        Route::post('/users/{user}/restore', [UserController::class, 'restore'])->name('users.restore');
        Route::delete('/users/{user}/force-delete', [UserController::class, 'forceDelete'])->name('users.force-delete');
    });
});
