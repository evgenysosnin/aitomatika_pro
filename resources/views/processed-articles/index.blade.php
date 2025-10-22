@extends('layouts.admin')

@section('title', 'Обработанные AI статьи')
@section('description', 'Просмотр всех обработанных статей')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Search and Filters -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('processed_articles.index') }}" class="row g-2">
                    <div class="col-md-8">
                        <input type="text" name="search" class="form-control" placeholder="Поиск по заголовку статьи или AI поста..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="launch_id" class="form-select">
                            <option value="">Все запуски</option>
                            @foreach(\App\Models\Launch::all() as $launch)
                                <option value="{{ $launch->id }}" {{ request('launch_id') == $launch->id ? 'selected' : '' }}>
                                    {{ $launch->name ?? 'Запуск #' . $launch->id }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 0 0 -14 0"/>
                                <path d="M21 21l-6 -6"/>
                            </svg>
                            Поиск
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Articles List -->
        <div class="card">
            @if($articles->count() > 0)
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>Обработка</th>
                                <th>Статья источник</th>
                                <th>AI обработка</th>
                                <th>Пост</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($articles as $article)
                            <tr>
                                <!-- Обработка -->
                                <td>
                                    <div class="d-flex flex-column">
                                        <div class="fw-bold">
                                            @if($article->launch)
                                                #{{ $article->launch->id }}
                                            @else
                                                Без запуска
                                            @endif
                                        </div>
                                        <div class="text-muted small">
                                            {{ $article->created_at->format('d.m.Y H:i') }}
                                        </div>
                                    </div>
                                </td>

                                <!-- Статья источник -->
                                <td>
                                    <div class="d-flex flex-column">
                                        <div class="text-muted small">
                                            @if($article->launch)
                                                Запуск: {{ $article->launch->name ?? '#' . $article->launch->id }}
                                            @else
                                                Без запуска
                                            @endif
                                        </div>
                                        <div class="fw-bold">
                                            {{ $article->title }}
                                        </div>
                                        @if($article->link)
                                            <div class="small">
                                                <a href="{{ $article->link }}" target="_blank" class="text-blue">
                                                    {{ Str::limit($article->link, 60) }}
                                                </a>
                                            </div>
                                        @else
                                            <div class="text-muted small">Нет ссылки</div>
                                        @endif
                                        @if($article->contentSource)
                                            <div class="small text-success mt-1">
                                                <strong>{{ $article->contentSource->name }}</strong>
                                                @if($article->contentSource->type)
                                                    [{{ $article->contentSource->type_name }}]
                                                @endif
                                                @if($article->contentSource->targetTgChannel)
                                                    &commat; {{ $article->contentSource->targetTgChannel->name }}
                                                @endif
                                            </div>
                                        @else
                                            <div class="text-muted small mt-1">Источник не указан</div>
                                        @endif
                                    </div>
                                </td>

                                <!-- AI обработка -->
                                <td>
                                    @if($article->postsAfterOpenai->count() > 0)
                                        @php $aiPost = $article->postsAfterOpenai->first(); @endphp
                                        <div class="d-flex flex-column">
                                            @if($aiPost->title)
                                                <div class="fw-bold">
                                                    {{ Str::limit($aiPost->title, 50) }}
                                                </div>
                                            @endif

                                            @if($aiPost->image_url)
                                                <div class="small">
                                                    <a href="{{ $aiPost->image_url }}" target="_blank" class="text-blue">
                                                        {{ Str::limit($aiPost->image_url, 60) }}
                                                    </a>
                                                </div>
                                            @endif

                                            @if($aiPost->hashtags)
                                                <div class="text-muted small">
                                                    Хештеги: {{ $aiPost->hashtags }}
                                                </div>
                                            @endif

                                            @if($aiPost->photo_keywords)
                                                <div class="text-muted small">
                                                    Ключевые слова: {{ $aiPost->photo_keywords }}
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted small">Нет обработки</span>
                                    @endif
                                </td>

                                <!-- Пост -->
                                <td>
                                    <div class="d-flex flex-column">
                                        <div class="fw-bold text-center">
                                            {{ $article->production_posts_count }}
                                        </div>
                                        <div class="text-muted small text-center">
                                            @if($article->production_posts_count > 0)
                                                клонов
                                            @else
                                                нет клонов
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Действия -->
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <button
                                            onclick="window.location.href='{{ route('processed_articles.show', $article) }}'"
                                            class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                                            title="Редактировать"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                <path d="M16 5l3 3"/>
                                            </svg>
                                        </button>

                                        <button
                                            onclick="confirmDeleteArticle({{ $article->id }}, '{{ addslashes($article->title) }}', '{{ $article->postsAfterOpenai->count() > 0 ? addslashes($article->postsAfterOpenai->first()->title) : 'Нет AI поста' }}')"
                                            class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center"
                                            title="Удалить статью и AI посты"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M4 7l16 0"/>
                                                <path d="M10 11l0 6"/>
                                                <path d="M14 11l0 6"/>
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-center">
                        {{ $articles->appends(request()->query())->links() }}
                    </div>
                </div>
            @else
                <div class="empty">
                    <div class="empty-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <p class="empty-title">Статей не найдено</p>
                    <p class="empty-subtitle text-muted">Попробуйте изменить параметры поиска</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal modal-blur fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col">
                        <p>Вы уверены, что хотите удалить:</p>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <div class="mb-3">
                                            <label class="form-label">Статья</label>
                                            <div class="form-control-plaintext" id="deleteArticleTitle"></div>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label">AI пост</label>
                                            <div class="form-control-plaintext" id="deleteAiPostTitle"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="text-danger mt-3">
                            <strong>Это действие удалит статью и связанный с ней AI подготовленный пост.</strong>
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-danger" onclick="deleteArticle()">Удалить</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentArticleId = null;

// Delete modal functions
function confirmDeleteArticle(articleId, articleTitle, aiPostTitle) {
    currentArticleId = articleId;
    document.getElementById('deleteArticleTitle').textContent = articleTitle;
    document.getElementById('deleteAiPostTitle').textContent = aiPostTitle;

    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function deleteArticle() {
    if (!currentArticleId) return;

    fetch(`/processed_articles/${currentArticleId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert('Ошибка при удалении: ' + (data.message || 'Неизвестная ошибка'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ошибка при удалении статьи');
    });
}
</script>
@endsection
