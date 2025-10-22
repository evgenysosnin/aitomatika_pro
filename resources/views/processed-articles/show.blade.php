@extends('layouts.tabler')

@section('title', 'Просмотр статьи')
@section('description', 'Детальная информация об обработанной статье')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Back Button -->
        <div class="page-header d-print-none mb-3">
            <div class="container-fluid">
                <div class="row g-2 align-items-center">
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <button type="button" class="btn btn-outline-primary" onclick="window.history.back()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M9 6l6 6l-6 6" />
                                </svg>
                                Назад
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-deck row-cards">
            <div class="col-12">
                <!-- Article Info -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Информация о статье</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Заголовок</label>
                                    <div class="form-control-plaintext">{{ $processedArticle->title }}</div>
                                </div>
                            </div>
                        </div>

                        @if($processedArticle->link)
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Ссылка на статью</label>
                                    <div class="form-control-plaintext">
                                        <a href="{{ $processedArticle->link }}" target="_blank" class="text-primary">
                                            {{ $processedArticle->link }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($processedArticle->contentSource)
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Источник</label>
                                    <div class="form-control-plaintext">
                                        <strong>{{ $processedArticle->contentSource->name }}</strong>
                                        @if($processedArticle->contentSource->link)
                                            <a href="{{ $processedArticle->contentSource->link }}" target="_blank" class="text-primary ms-2">
                                                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Тип источника</label>
                                    <div class="form-control-plaintext">
                                        @if($processedArticle->contentSource->type)
                                            {{ $processedArticle->contentSource->type_name }}
                                        @else
                                            <span class="text-muted">Не указан</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Канал</label>
                                    <div class="form-control-plaintext">
                                        @if($processedArticle->contentSource->targetTgChannel)
                                            {{ $processedArticle->contentSource->targetTgChannel->name }}
                                        @else
                                            <span class="text-muted">Не указан</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Создано</label>
                                    <div class="form-control-plaintext">{{ $processedArticle->created_at->format('d.m.Y H:i:s') }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Обновлено</label>
                                    <div class="form-control-plaintext">{{ $processedArticle->updated_at->format('d.m.Y H:i:s') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Prepared Post -->
        @if($processedArticle->postsAfterOpenai->count() > 0)
        <div class="row row-deck row-cards mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">AI подготовленный пост для публикации</h3>
                    </div>
                    <div class="card-body">
                        @php
                        $post = $processedArticle->postsAfterOpenai->first();
                        @endphp

                        <!-- Post Header -->
                        <div class="row mb-4">
                            <div class="col">
                                <div class="d-flex align-items-center">
                                    <h4 class="mb-0 me-3">Пост #{{ $post->id }}</h4>
                                    @if($post->role)
                                    <span class="badge bg-blue">{{ $post->role }}</span>
                                    @endif
                                    @if($post->finish_reason)
                                    <span class="badge bg-secondary ms-1">{{ $post->finish_reason }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-auto">
                                <span class="text-muted">
                                    {{ $post->created_at->format('d.m.Y H:i') }}
                                </span>
                            </div>
                        </div>

                        <!-- Post Content -->
                        <div class="row">
                            @if($post->title)
                            <div class="col-12 mb-3">
                                <label class="form-label">Заголовок</label>
                                <div class="form-control-plaintext">{{ $post->title }}</div>
                            </div>
                            @endif

                            @if($post->content)
                            <div class="col-12 mb-3">
                                <label class="form-label">Содержимое</label>
                                <div class="form-control-plaintext">
                                    {!! nl2br(e($post->content)) !!}
                                </div>
                            </div>
                            @endif

                            @if($post->image_url)
                            <div class="col-12 mb-3">
                                <label class="form-label">Изображение</label>
                                <div class="mt-2">
                                    <img src="{{ $post->image_url }}"
                                        alt="Post image"
                                        class="img-fluid rounded cursor-pointer"
                                        style="max-height: 300px;"
                                        onclick="openImageModal('{{ $post->image_url }}')">
                                    <div class="mt-2">
                                        <button type="button"
                                            onclick="openImageModal('{{ $post->image_url }}')"
                                            class="btn btn-sm btn-outline-primary">
                                            Открыть изображение в модальном окне
                                        </button>
                                        <a href="{{ $post->image_url }}" target="_blank"
                                            class="btn btn-sm btn-outline-secondary ms-2">
                                            Открыть в новой вкладке
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Metadata Grid -->
                            <div class="row">
                                @if($post->brand)
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Бренд</label>
                                    <div class="form-control-plaintext">{{ $post->brand }}</div>
                                </div>
                                @endif

                                @if($post->photo_keywords)
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Ключевые слова для фото</label>
                                    <div class="form-control-plaintext">{{ $post->photo_keywords }}</div>
                                </div>
                                @endif

                                @if($post->adv_eval !== null)
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Оценка рекламы</label>
                                    <div class="d-flex align-items-center">
                                        <span class="me-2">{{ $post->adv_eval }}/10</span>
                                        <div class="progress flex-fill" style="height: 8px;">
                                            <div class="progress-bar" style="width: {{ ($post->adv_eval / 10) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @if($post->hashtags)
                                <div class="col-12 mb-3">
                                    <label class="form-label">Хештеги</label>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach(explode(' ', $post->hashtags) as $hashtag)
                                        @if(trim($hashtag))
                                        <span class="badge bg-purple">{{ trim($hashtag) }}</span>
                                        @endif
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <!-- Immediate Posting Fields -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">UUID быстрой публикации</label>
                                    <div class="form-control-plaintext">
                                        @if($post->immediate_posting_session_uuid)
                                            <code>{{ $post->immediate_posting_session_uuid }}</code>
                                        @else
                                            <span class="text-muted">Не установлен</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Время быстрой публикации</label>
                                    <div class="form-control-plaintext">
                                        @if($post->immediate_posted_at)
                                            {{ $post->immediate_posted_at->format('d.m.Y H:i:s') }}
                                        @else
                                            @php
                                                $timeSinceCreated = $post->created_at->diffInMinutes(now());
                                            @endphp
                                            @if($timeSinceCreated >= 10)
                                                <span class="text-danger">Время истекло</span>
                                            @else
                                                <span class="text-muted">Не производилась</span>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Clone Button -->
                            <div class="card-footer">
                                <form method="POST" action="{{ route('posts.clone_from_ai', $post->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary w-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 16h-6a2 2 0 0 1 -2 -2v-8a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v6" />
                                            <path d="M16 8h6a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-8a2 2 0 0 1 -2 -2v-6" />
                                        </svg>
                                        Клонировать и редактировать
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Клоны -->
        @php $aiPost = $processedArticle->postsAfterOpenai->first(); @endphp
        @if($aiPost && $aiPost->productionPosts && $aiPost->productionPosts->count() > 0)
        <div class="row row-deck row-cards mt-4">
            <div class="">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Клоны</h3>
                        <!--
                        <div class="card-subtitle">Посты для публикации, созданные на основе этого AI поста</div>
                        -->
                    </div>
                    <div class="card-body">
                        @foreach($aiPost->productionPosts as $productionPost)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col">
                                        <div class="d-flex align-items-center">
                                            <h5 class="mb-0 me-3">Пост #{{ $productionPost->id }}</h5>
                                            @if($productionPost->is_draft)
                                            <span class="badge bg-warning">Черновик</span>
                                            @elseif($productionPost->published_at)
                                            <span class="badge bg-success">Опубликован</span>
                                            @else
                                            <span class="badge bg-info">Ожидает публикации</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-auto text-end">
                                        <div class="text-muted">
                                            Создал: {{ $productionPost->creator->name }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ $productionPost->created_at->format('d.m.Y H:i') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    @if($productionPost->title)
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Заголовок</label>
                                        <div class="form-control-plaintext">{{ $productionPost->title }}</div>
                                    </div>
                                    @endif

                                    @if($productionPost->content)
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Содержимое</label>
                                        <div class="form-control-plaintext">
                                            {!! nl2br($productionPost->content, 200) !!}
                                        </div>
                                    </div>
                                    @endif

                                    @if($productionPost->image_url)
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Изображение</label>
                                        <div class="mt-2">
                                            <img src="{{ $productionPost->image_url }}"
                                                alt="Post image"
                                                class="img-fluid rounded cursor-pointer"
                                                style="max-height: 150px;"
                                                onclick="openImageModal('{{ $productionPost->image_url }}')">
                                            <div class="mt-2">
                                                <button type="button"
                                                    onclick="openImageModal('{{ $productionPost->image_url }}')"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Открыть превью
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($productionPost->hash_tags)
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Хештеги</label>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach(explode(' ', $productionPost->hash_tags) as $hashtag)
                                            @if(trim($hashtag))
                                            <span class="badge bg-purple">{{ trim($hashtag) }}</span>
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif

                                    @if($productionPost->publish_time)
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Запланированное время публикации</label>
                                        <div class="form-control-plaintext">{{ $productionPost->publish_time->format('d.m.Y H:i') }}</div>
                                    </div>
                                    @endif

                                    @if($productionPost->published_at)
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Фактическое время публикации</label>
                                        <div class="form-control-plaintext">{{ $productionPost->published_at->format('d.m.Y H:i') }}</div>
                                    </div>
                                    @endif
                                </div>

                                <div class="card-footer">
                                    <a href="{{ route('posts.edit', $productionPost) }}"
                                        class="btn btn-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                            <path d="M16 5l3 3" />
                                        </svg>
                                        Редактировать
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Image Modal -->
        <div class="modal modal-blur fade" id="imageModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Просмотр изображения</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="modalImage" src="" alt="Modal image" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </div>

        <script>
            function openImageModal(imageUrl) {
                const modalImage = document.getElementById('modalImage');
                modalImage.src = imageUrl;

                const modal = new bootstrap.Modal(document.getElementById('imageModal'));
                modal.show();
            }

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('imageModal'));
                    if (modal) {
                        modal.hide();
                    }
                }
            });
        </script>
        @endsection
