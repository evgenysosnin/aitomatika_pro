@extends('layouts.admin')

@section('title', 'Редактирование поста')
@section('description', 'Редактируйте пост перед публикацией')

@section('breadcrumb')
<span class="text-muted">/</span>
<a href="{{ route('processed_articles.index') }}" class="text-muted hover:text-primary">Обработанные посты</a>
<span class="text-muted">/</span>
<span>Редактирование поста</span>
@endsection

@section('content')
<div class="row">
    <!-- Header -->
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
            </div>
            <x-button variant="outline-secondary" href="{{ route('posts.index') }}">
                <svg class="icon me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Назад
            </x-button>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success') && !str_contains(session('success'), 'клонирован'))
    <!--
        <div class="col-12">
            <div class="alert alert-success" role="alert">
                {{ session('success') }} 2
            </div>
        </div>
    -->
    @endif

    @if(session('error'))
    <div class="col-12">
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    </div>
    @endif

    <!-- Edit Form -->
    <div class="col-12">
        <form method="POST" action="{{ route('posts.update', $post) }}">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    @if(!$post->published_at)
                    <!-- Post Content -->
                    <x-card class="mb-4" style="background: #EEEEFF;">
                        <x-card-header style="background: #AAAAFF;">
                            <x-card-title>Содержимое поста</x-card-title>
                        </x-card-header>
                        <x-card-content>
                            <!-- Title -->
                            <div class="mb-3">
                                <x-label for="title">Заголовок</x-label>
                                <x-input
                                    id="title"
                                    name="title"
                                    value="{{ old('title', $post->title) }}"
                                    required />
                                @error('title')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Content -->
                            <div class="mb-3">
                                <x-label for="content">Текст поста</x-label>
                                <textarea
                                    id="content"
                                    name="content"
                                    rows="8"
                                    class="form-control"
                                    required>{{ old('content', $post->content) }}</textarea>
                                @error('content')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Image URL -->
                            <div class="mb-3">
                                <x-label for="image_url">Ссылка на изображение</x-label>
                                <x-input
                                    id="image_url"
                                    name="image_url"
                                    type="url"
                                    value="{{ old('image_url', $post->image_url) }}" />
                                @error('image_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                <!-- Image preview bound to image_url -->
                                <div class="mt-2">
                                    <img
                                        id="image_url_preview"
                                        src="{{ old('image_url', $post->image_url) }}"
                                        alt="Превью изображения поста"
                                        class="border rounded"
                                        style="max-height: 120px; width: auto; display: {{ old('image_url', $post->image_url) ? 'inline-block' : 'none' }};">
                                </div>
                            </div>

                            <!-- Hash Tags -->
                            <div class="mb-3">
                                <x-label for="hash_tags">Хештеги (через пробел)</x-label>
                                <x-input
                                    id="hash_tags"
                                    name="hash_tags"
                                    value="{{ old('hash_tags', $post->hash_tags) }}"
                                    placeholder="#технологии #новости #ai" />
                                @error('hash_tags')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr />

                            <!-- Channel Selection -->
                            <div class="mb-3">
                                <x-label for="target_tg_channel_id">Канал публикации</x-label>
                                <select
                                    id="target_tg_channel_id"
                                    name="target_tg_channel_id"
                                    class="form-select @error('target_tg_channel_id') is-invalid @enderror">
                                    <option value="">Выберите канал</option>
                                    @foreach($channels as $channel)
                                    <option value="{{ $channel->id }}"
                                        {{ old('target_tg_channel_id', $post->target_tg_channel_id) == $channel->id ? 'selected' : '' }}>
                                        {{ $channel->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('target_tg_channel_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </x-card-content>
                    </x-card>

                    <!-- Image Generation Block -->
                    <x-card class="mb-4">
                        <x-card-header>
                            <x-card-title>Работа с изображениями</x-card-title>
                        </x-card-header>
                        <x-card-content>
                            <!-- Generated image preview (linked to image_preview_url) -->
                            <div class="mb-2">
                                <x-label>Сгенерированное или найденное изображение</x-label>
                            </div>
                            <div class="mb-3">
                                <img
                                    id="generated-image-preview"
                                    src="{{ old('image_preview_url', $post->image_preview_url) }}"
                                    alt="Сгенерированное изображение"
                                    class="border rounded"
                                    style="max-height: 120px; width: auto; display: {{ old('image_preview_url', $post->image_preview_url) ? 'inline-block' : 'none' }};">
                                <div class="form-text">Это превью заполняется генерацией и связано с полем "Ссылка на превью".</div>
                            </div>
                            <!-- Preview URL field -->
                            <div class="mb-3">
                                <x-label for="image_preview_url">Ссылка на превью</x-label>
                                <div class="input-group">
                                    <x-input
                                        id="image_preview_url"
                                        name="image_preview_url"
                                        type="url"
                                        value="{{ old('image_preview_url', $post->image_preview_url) }}" />
                                    <button type="button" id="btn-copy-preview-to-image" class="btn btn-outline-secondary" title="Перенести в 'Ссылка на изображение'">
                                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                        </svg>
                                    </button>
                                </div>
                                @error('image_preview_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="button" id="btn-upload-image" class="btn btn-success ms-2">Загрузить изображение</button>

                            <hr />

                            <!-- DALL-E prompt -->
                            <div class="mb-3">
                                <x-label for="open_ai_prompt">Промт для DALL-E</x-label>
                                <textarea
                                    id="open_ai_prompt"
                                    name="open_ai_prompt"
                                    rows="4"
                                    class="form-control"
                                    placeholder="Опишите, какое изображение нужно сгенерировать...">{{ old('open_ai_prompt', $post->open_ai_prompt) }}</textarea>
                                @error('open_ai_prompt')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Prompt generation controls -->
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <button type="button" id="btn-generate-prompt-by-text" class="btn btn-sm btn-outline-secondary">Сгенерировать промт по тексту</button>
                                <button type="button" id="btn-generate-prompt-by-hashtags" class="btn btn-sm btn-outline-secondary">Сгенерировать промт по хештегам</button>
                            </div>

                            <!-- Generate image button -->
                            <div class="mb-3">
                                <button type="button" id="btn-generate-image" class="btn btn-primary">Сгенерировать изображение в DALL-E</button>
                            </div>

                            <hr />

                            <!-- Unsplash search -->
                            <div class="mb-3">
                                <x-label for="unsplash_keywords">Ключевые слова для Unsplash</x-label>
                                <x-input
                                    id="unsplash_keywords"
                                    name="unsplash_keywords"
                                    value="{{ old('unsplash_keywords', $post->unsplash_keywords) }}" />
                                @error('unsplash_keywords')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <button type="button" id="btn-unsplash-search" class="btn btn-primary">Найти изображения в Unsplash</button>
                            </div>

                            <div id="unsplash-results" class="row g-2"></div>

                            <hr />
                        </x-card-content>
                    </x-card>
                    @else
                    <!-- Read-only Post Content -->
                    <x-card class="mb-4">
                        <x-card-header>
                            <x-card-title>Содержимое поста</x-card-title>
                        </x-card-header>
                        <x-card-content>
                            <div class="mb-3">
                                <label class="form-label text-muted">Заголовок</label>
                                <p class="text-body">{{ $post->title }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Текст поста</label>
                                <div class="text-body" style="white-space: pre-wrap;">{{ $post->content }}</div>
                            </div>
                            @if($post->image_url)
                            <div class="mb-3">
                                <label class="form-label text-muted">Ссылка на изображение</label>
                                <p class="text-body">
                                    <a href="{{ $post->image_url }}" target="_blank" class="text-primary">{{ $post->image_url }}</a>
                                </p>
                            </div>
                            @endif
                            @if($post->hash_tags)
                            <div class="mb-3">
                                <label class="form-label text-muted">Хештеги</label>
                                <p class="text-body">{{ $post->hash_tags }}</p>
                            </div>
                            @endif
                        </x-card-content>
                    </x-card>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    @if(!$post->published_at)
                    <!-- Post Settings -->
                    <x-card class="mb-4" style="background: #EEEEFF;">
                        <x-card-header style="background: #AAAAFF;">
                            <x-card-title>Настройки публикации</x-card-title>
                        </x-card-header>
                        <x-card-content>
                            <!-- Draft Status -->
                            <div class="form-check mb-3">
                                <input
                                    type="checkbox"
                                    id="is_draft"
                                    name="is_draft"
                                    value="1"
                                    {{ old('is_draft', $post->is_draft) ? 'checked' : '' }}
                                    class="form-check-input" />
                                <x-label for="is_draft" class="form-check-label">Сохранить как черновик</x-label>
                            </div>

                            <!-- Publish Time -->
                            <div class="mb-3">
                                <x-label for="publish_time">Время публикации</x-label>
                                <div class="input-group">
                                    <x-input
                                        id="publish_time"
                                        name="publish_time"
                                        type="datetime-local"
                                        value="{{ old('publish_time', $post->publish_time ? $post->publish_time->format('Y-m-d\TH:i') : '') }}" />
                                    <button type="button" class="btn btn-outline-secondary" onclick="resetPublishTime()" title="Сбросить время публикации">
                                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div class="form-text">Оставьте пустым для немедленной публикации</div>
                                @error('publish_time')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </x-card-content>
                    </x-card>
                    @endif

                    <!-- Post Info -->
                    <x-card class="mb-4">
                        <x-card-header>
                            <x-card-title>Информация о посте</x-card-title>
                        </x-card-header>
                        <x-card-content>
                            <div class="mb-3">
                                <label class="form-label text-muted">ID поста</label>
                                <p class="text-body">#{{ $post->id }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Создан</label>
                                <p class="text-body">{{ $post->created_at->format('d.m.Y H:i:s') }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Обновлен</label>
                                <p class="text-body">{{ $post->updated_at->format('d.m.Y H:i:s') }}</p>
                            </div>
                            @if($post->publish_time)
                            <div class="mb-3">
                                <label class="form-label text-muted">Запланированное время публикации</label>
                                <p class="text-body">{{ $post->publish_time->format('d.m.Y H:i:s') }}</p>
                            </div>
                            @endif
                            @if($post->published_at)
                            <div class="mb-3">
                                <label class="form-label text-muted">Фактическое время публикации</label>
                                <p class="text-body">{{ $post->published_at->format('d.m.Y H:i:s') }}</p>
                            </div>
                            @endif
                            @if($post->postAfterAi)
                            <div class="mb-3">
                                <label class="form-label text-muted">Основан на AI посте</label>
                                <div>
                                    <a href="{{ route('processed_articles.show', $post->postAfterAi->processedArticle) }}"
                                        class="text-primary"
                                        title="{{ $post->postAfterAi->title }}">
                                        {{ Str::limit($post->postAfterAi->title, 50) }}
                                    </a>
                                </div>
                            </div>
                            @endif
                            @if($post->contentSource)
                            <div class="mb-3">
                                <label class="form-label text-muted">Источник</label>
                                <div>
                                    <span class="text-body">
                                        @if($post->contentSource->type)
                                        [{{ $post->contentSource->type_name }}]
                                        @endif
                                        {{ $post->contentSource->name }}
                                    </span>
                                    @if($post->contentSource->link)
                                    <a href="{{ $post->contentSource->link }}" target="_blank" class="text-primary ms-2">
                                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                    </a>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </x-card-content>
                    </x-card>

                    @if(!$post->published_at)
                    <!-- Actions -->
                    <x-card class="mb-4" style="background: #FFEEEE;">
                        <x-card-header style="background: #FFAAAA;">
                            <x-card-title>Действия</x-card-title>
                        </x-card-header>
                        <x-card-content>
                            <x-button type="submit" class="w-100 mb-2">
                                <svg class="icon me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Сохранить изменения
                            </x-button>
                        </x-card-content>
                    </x-card>
                    @else
                    <!-- Published Notice -->
                    <x-card class="mb-4">
                        <x-card-header>
                            <x-card-title>Пост опубликован</x-card-title>
                        </x-card-header>
                        <x-card-content>
                            <div class="alert alert-info" role="alert">
                                <svg class="icon me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Этот пост уже опубликован и не может быть изменен.
                            </div>
                        </x-card-content>
                    </x-card>
                    @endif

                </div>
            </div>
        </form>
    </div>

    @if($post->canBeDeleted())
    <!-- Delete Form - Outside of main edit form -->
    <!--
    <div class="col-12">
        <x-card class="mb-4">
            <x-card-header>
                <x-card-title>Опасные действия</x-card-title>
            </x-card-header>
            <x-card-content>
                <form method="POST" action="{{ route('posts.destroy', $post) }}"
                      onsubmit="return confirm('Вы уверены, что хотите удалить этот пост?')">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="destructive" class="w-100">
                        <svg class="icon me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Удалить пост
                    </x-button>
                </form>
            </x-card-content>
        </x-card>
    </div>
    -->
    @endif
</div>

<script>
    function resetPublishTime() {
        document.getElementById('publish_time').value = '';
    }

    // Bind image_url input to preview
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('image_url');
        const preview = document.getElementById('image_url_preview');
        if (!input || !preview) return;

        function updatePreview() {
            const url = input.value.trim();
            if (url) {
                preview.src = url;
                preview.style.display = 'inline-block';
            } else {
                preview.removeAttribute('src');
                preview.style.display = 'none';
            }
        }

        input.addEventListener('input', updatePreview);
    });

    // Generate prompt by text
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('btn-generate-prompt-by-text');
        const textarea = document.getElementById('open_ai_prompt');
        if (!btn || !textarea) return;

        btn.addEventListener('click', async function() {
            btn.disabled = true;
            const original = btn.innerHTML;
            btn.innerHTML = 'Генерация...';
            try {
                const resp = await fetch("{{ route('posts.generate_prompt_by_text', $post) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                });
                if (!resp.ok) throw new Error('Request failed');
                const data = await resp.json();
                if (data && data.prompt) {
                    textarea.value = data.prompt;
                }
            } catch (e) {
                alert('Ошибка генерации промта');
            } finally {
                btn.disabled = false;
                btn.innerHTML = original;
            }
        });
    });

    // Generate prompt by hashtags
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('btn-generate-prompt-by-hashtags');
        const textarea = document.getElementById('open_ai_prompt');
        if (!btn || !textarea) return;

        btn.addEventListener('click', async function() {
            btn.disabled = true;
            const original = btn.innerHTML;
            btn.innerHTML = 'Генерация...';
            try {
                const resp = await fetch("{{ route('posts.generate_prompt_by_hashtags', $post) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                });
                if (!resp.ok) throw new Error('Request failed');
                const data = await resp.json();
                if (data && data.prompt) {
                    textarea.value = data.prompt;
                }
            } catch (e) {
                alert('Ошибка генерации промта');
            } finally {
                btn.disabled = false;
                btn.innerHTML = original;
            }
        });
    });

    // Generate image in DALL-E
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('btn-generate-image');
        const textarea = document.getElementById('open_ai_prompt');
        const urlInput = document.getElementById('image_preview_url');
        const genPreview = document.getElementById('generated-image-preview');
        if (!btn || !textarea || !urlInput || !genPreview) return;

        btn.addEventListener('click', async function() {
            const prompt = (textarea.value || '').trim();
            if (!prompt) {
                alert('Сначала заполните промт для DALL-E');
                return;
            }
            btn.disabled = true;
            const original = btn.innerHTML;
            btn.innerHTML = 'Генерация...';
            try {
                const resp = await fetch("{{ route('posts.generate_image', $post) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        prompt
                    })
                });
                if (!resp.ok) throw new Error('Request failed');
                const data = await resp.json();
                if (data && data.image_preview_url) {
                    urlInput.value = data.image_preview_url;
                    genPreview.src = data.image_preview_url;
                    genPreview.style.display = 'inline-block';
                }
            } catch (e) {
                alert('Ошибка генерации изображения');
            } finally {
                btn.disabled = false;
                btn.innerHTML = original;
            }
        });
    });

    // Copy preview URL into main image URL
    document.addEventListener('DOMContentLoaded', function() {
        const copyBtn = document.getElementById('btn-copy-preview-to-image');
        const previewInput = document.getElementById('image_preview_url');
        const imageInput = document.getElementById('image_url');
        const imagePreview = document.getElementById('image_url_preview');
        if (!copyBtn || !previewInput || !imageInput) return;

        copyBtn.addEventListener('click', function() {
            const val = (previewInput.value || '').trim();
            imageInput.value = val;
            if (val && imagePreview) {
                imagePreview.src = val;
                imagePreview.style.display = 'inline-block';
            }
            showToast('Ссылка перенесена. Не забудьте сохранить изменения.');
        });
    });

    // Simple toast notification
    function showToast(message, type = 'success') {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.style.position = 'fixed';
            container.style.right = '16px';
            container.style.bottom = '16px';
            container.style.zIndex = '1080';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `alert alert-${type} shadow-sm mb-2`;
        toast.style.minWidth = '240px';
        toast.innerText = message;
        container.appendChild(toast);

        setTimeout(() => {
            toast.style.transition = 'opacity .3s ease';
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 2000);
    }

    // Unsplash search
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('btn-unsplash-search');
        const input = document.getElementById('unsplash_keywords');
        const container = document.getElementById('unsplash-results');
        if (!btn || !input || !container) return;

        btn.addEventListener('click', async function() {
            const keywords = (input.value || '').trim();
            if (!keywords) {
                showToast('Введите ключевые слова для поиска', 'danger');
                return;
            }
            btn.disabled = true;
            const original = btn.innerHTML;
            btn.innerHTML = 'Поиск...';
            container.innerHTML = '';
            try {
                const resp = await fetch("{{ route('posts.unsplash_search', $post) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        keywords
                    })
                });
                if (!resp.ok) throw new Error('Request failed');
                const data = await resp.json();
                const images = (data && data.images) ? data.images : [];
                if (images.length === 0) {
                    container.innerHTML = '<div class="text-muted">Ничего не найдено</div>';
                } else {
                    const html = images.map(img => {
                        const thumb = img.small || img.thumb || img.regular || '';
                        const useUrl = img.regular || img.small || img.full || thumb;
                        const alt = (img.alt || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                        return '<div class="col-6 col-md-3">\
                                    <div class="card h-100">\
                                        <img src="' + thumb + '" class="card-img-top" alt="' + alt + '">\
                                        <div class="card-body p-2 d-flex align-items-center justify-content-between">\
                                            <div class="small text-muted text-truncate" style="max-width: 75%">' + (img.author || '') + '</div>\
                                            <button type="button" class="btn btn-sm btn-outline-secondary" title="Подставить в превью" data-insert-url="' + useUrl.replace(/"/g, '&quot;') + '">\
                                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">\
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>\
                                                </svg>\
                                            </button>\
                                        </div>\
                                    </div>\
                                </div>';
                    }).join('');
                    container.innerHTML = html;
                }
            } catch (e) {
                showToast('Ошибка поиска изображений', 'danger');
            } finally {
                btn.disabled = false;
                btn.innerHTML = original;
            }
        });

        // Delegate click for insert buttons
        container.addEventListener('click', function(e) {
            const target = e.target.closest('[data-insert-url]');
            if (!target) return;
            const url = target.getAttribute('data-insert-url');
            const previewInput = document.getElementById('image_preview_url');
            const genPreview = document.getElementById('generated-image-preview');
            if (previewInput) previewInput.value = url;
            if (genPreview) {
                genPreview.src = url;
                genPreview.style.display = 'inline-block';
            }
            showToast('Ссылка из Unsplash подставлена в "Ссылка на превью"');
        });
    });

    // ImageKit upload functionality with modal
    document.addEventListener('DOMContentLoaded', function() {
        console.log('ImageKit upload script loaded');

        const uploadBtn = document.getElementById('btn-upload-image');
        const modal = document.getElementById('imageUploadModal');
        const modalUploadBtn = document.getElementById('imagekit-upload-btn');
        const fileInput = document.getElementById('imagekit-file');
        const spinner = document.getElementById('imagekit-spinner');
        const btnText = document.getElementById('imagekit-btn-text');
        const progress = document.getElementById('imagekit-progress');
        const progressBar = progress ? progress.querySelector('.progress-bar') : null;
        const progressText = document.getElementById('imagekit-progress-text');
        const result = document.getElementById('imagekit-result');
        const error = document.getElementById('imagekit-error');
        const preview = document.getElementById('imagekit-preview');
        const urlInput = document.getElementById('imagekit-url');

        console.log('Modal elements:', {
            uploadBtn: !!uploadBtn,
            modal: !!modal,
            modalUploadBtn: !!modalUploadBtn,
            fileInput: !!fileInput,
            spinner: !!spinner,
            btnText: !!btnText,
            progress: !!progress,
            progressBar: !!progressBar,
            progressText: !!progressText,
            result: !!result,
            error: !!error,
            preview: !!preview,
            urlInput: !!urlInput
        });

        if (!uploadBtn || !modal || !modalUploadBtn || !fileInput) {
            console.error('Required modal elements not found');
            return;
        }

        // Open modal when upload button is clicked
        uploadBtn.addEventListener('click', function() {
            console.log('Opening upload modal');
            // Reset modal state
            fileInput.value = '';
            result.style.display = 'none';
            error.style.display = 'none';
            progress.style.display = 'none';
            modalUploadBtn.disabled = false;
            btnText.textContent = 'Загрузить';
            spinner.classList.add('d-none');

            // Show modal
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        });

        // Handle file selection
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                console.log('File selected:', file.name, file.size);
                // Enable upload button
                modalUploadBtn.disabled = false;
            }
        });

        // Handle upload button click in modal
        modalUploadBtn.addEventListener('click', async function() {
            const file = fileInput.files[0];
            if (!file) {
                showToast('Выберите файл для загрузки', 'danger');
                return;
            }

            // Validate file size (1.5MB max)
            if (file.size > 1.5 * 1024 * 1024) {
                showToast('Размер файла не должен превышать 1.5MB', 'danger');
                return;
            }

            console.log('Starting upload:', file.name);

            // Show progress
            modalUploadBtn.disabled = true;
            spinner.classList.remove('d-none');
            btnText.textContent = 'Загрузка...';
            progress.style.display = 'block';
            result.style.display = 'none';
            error.style.display = 'none';

            // Simulate progress
            let progressValue = 0;
            const progressInterval = setInterval(() => {
                progressValue += Math.random() * 15;
                if (progressValue > 90) progressValue = 90;
                progressBar.style.width = progressValue + '%';
                progressText.textContent = `Загрузка... ${Math.round(progressValue)}%`;
            }, 200);

            try {
                const formData = new FormData();
                formData.append('image', file);

                console.log('Sending request to:', "{{ route('posts.upload_imagekit', $post) }}");

                const response = await fetch("{{ route('posts.upload_imagekit', $post) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                console.log('Response status:', response.status);

                clearInterval(progressInterval);
                progressBar.style.width = '100%';
                progressText.textContent = 'Обработка...';

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message || 'Ошибка при загрузке');
                }

                const data = await response.json();
                console.log('Upload response:', data);

                if (data.success) {
                    // Use original URL for immediate preview (no processing delay)
                    const originalUrl = data.data.originalUrl || data.data.url;
                    const optimizedUrl = data.data.url;

                    // Show success result with original URL for immediate display
                    preview.src = originalUrl;
                    urlInput.value = optimizedUrl; // Show optimized URL in modal
                    result.style.display = 'block';

                    // Automatically set the ORIGINAL URL in "Ссылка на превью" field
                    const previewUrlInput = document.getElementById('image_preview_url');
                    const generatedImagePreview = document.getElementById('generated-image-preview');

                    if (previewUrlInput) {
                        // Use original URL for immediate availability
                        previewUrlInput.value = originalUrl;
                    }
                    if (generatedImagePreview) {
                        // Show original URL in preview for immediate display
                        generatedImagePreview.src = originalUrl;
                        generatedImagePreview.style.display = 'inline-block';
                    }

                    showToast('Изображение успешно загружено! URL подставлен в поле "Ссылка на превью".');

                    // Close modal after 2 seconds
                    setTimeout(() => {
                        const bsModal = bootstrap.Modal.getInstance(modal);
                        if (bsModal) {
                            bsModal.hide();
                        }
                    }, 2000);

                } else {
                    throw new Error(data.message || 'Ошибка при загрузке');
                }

            } catch (err) {
                console.error('Upload error:', err);
                // Show error
                document.getElementById('imagekit-error-message').textContent = err.message;
                error.style.display = 'block';
                showToast('Ошибка при загрузке: ' + err.message, 'danger');
            } finally {
                // Reset UI
                modalUploadBtn.disabled = false;
                spinner.classList.add('d-none');
                btnText.textContent = 'Загрузить';
                progress.style.display = 'none';
                progressBar.style.width = '0%';
            }
        });
    });

    // Copy ImageKit URL function
    function copyImageKitUrl() {
        const urlInput = document.getElementById('imagekit-url');
        if (urlInput && urlInput.value) {
            navigator.clipboard.writeText(urlInput.value).then(() => {
                showToast('URL скопирован в буфер обмена!');
            }).catch(() => {
                showToast('Не удалось скопировать URL', 'danger');
            });
        }
    }

    // Use ImageKit URL function
    function useImageKitUrl() {
        const urlInput = document.getElementById('imagekit-url');
        const imageUrlInput = document.getElementById('image_url');
        const imagePreview = document.getElementById('image_url_preview');
        const previewUrlInput = document.getElementById('image_preview_url');
        const generatedImagePreview = document.getElementById('generated-image-preview');

        if (urlInput && urlInput.value) {
            // Set in main image URL field
            if (imageUrlInput) {
                imageUrlInput.value = urlInput.value;
            }
            if (imagePreview) {
                imagePreview.src = urlInput.value;
                imagePreview.style.display = 'inline-block';
            }

            // Also set in preview URL field (use original URL if available)
            if (previewUrlInput) {
                // Try to get original URL from the result data, fallback to optimized URL
                const resultDiv = document.getElementById('imagekit-result');
                if (resultDiv && resultDiv.style.display !== 'none') {
                    // If result is visible, we can get the original URL from the data
                    // For now, use the optimized URL as fallback
                    previewUrlInput.value = urlInput.value;
                } else {
                    previewUrlInput.value = urlInput.value;
                }
            }
            if (generatedImagePreview) {
                generatedImagePreview.src = urlInput.value;
                generatedImagePreview.style.display = 'inline-block';
            }

            showToast('URL изображения подставлен в поля "Ссылка на изображение" и "Ссылка на превью"!');
        }
    }
</script>

<!-- Image Upload Modal -->
<div class="modal fade" id="imageUploadModal" tabindex="-1" aria-labelledby="imageUploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageUploadModalLabel">Загрузка изображения на ImageKit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <div class="form-text mb-2">
                        Выберите изображение для загрузки. Оригинальное изображение будет доступно мгновенно, оптимизированное (JPEG, качество 85%, макс. размер 1200px) - через несколько секунд.
                    </div>

                    <form id="imagekit-upload-form" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="imagekit-file" class="form-label">Выберите файл</label>
                            <input type="file"
                                id="imagekit-file"
                                name="image"
                                class="form-control"
                                accept="image/*"
                                required>
                            <div class="form-text">Поддерживаемые форматы: JPEG, PNG, JPG, GIF, WebP. Максимальный размер: 10MB</div>
                        </div>

                        <!-- Upload Progress -->
                        <div id="imagekit-progress" class="mb-3" style="display: none;">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                            <div class="text-center mt-2">
                                <small id="imagekit-progress-text">Загрузка...</small>
                            </div>
                        </div>

                        <!-- Upload Result -->
                        <div id="imagekit-result" class="mb-3" style="display: none;">
                            <div class="alert alert-success">
                                <h6>Изображение успешно загружено!</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <img id="imagekit-preview" src="" alt="Загруженное изображение" class="img-fluid border rounded" style="max-height: 200px;">
                                        <div class="form-text mt-2">
                                            <small>Показывается оригинальное изображение (мгновенно доступно)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Оптимизированный URL:</strong></p>
                                        <div class="input-group mb-2">
                                            <input type="text" id="imagekit-url" class="form-control" readonly>
                                            <button type="button" class="btn btn-outline-secondary" onclick="copyImageKitUrl()">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="form-text">
                                            <small>Оптимизированное изображение (JPEG, качество 85%, макс. 1200px) будет доступно через несколько секунд</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Error -->
                        <div id="imagekit-error" class="mb-3" style="display: none;">
                            <div class="alert alert-danger">
                                <h6>Ошибка при загрузке</h6>
                                <p id="imagekit-error-message"></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-primary" id="imagekit-upload-btn">
                    <span class="spinner-border spinner-border-sm d-none" id="imagekit-spinner"></span>
                    <span id="imagekit-btn-text">Загрузить</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
