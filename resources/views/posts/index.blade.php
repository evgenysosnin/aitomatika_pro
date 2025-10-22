@extends('layouts.admin')

@section('title', 'Посты для публикации')
@section('description', 'Управление постами для публикации')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Create Button -->
        <div class="mb-3 d-flex justify-content-end">
            <button type="button" class="btn btn-primary" onclick="showCreatePostModal()">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 4v16m8-8H4"/>
                </svg>
                Создать новый
            </button>
        </div>

        <!-- Search and Filters -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('posts.index') }}" class="row g-2">
                    <div class="col-md-8">
                        <input type="text" name="search" class="form-control w-100" placeholder="Поиск по заголовку или содержимому..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select w-100">
                            <option value="">Все посты</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Черновики</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Ожидает публикации</option>
                            <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Опубликованные</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="btn-list w-100">
                            @if(request('search') || request('status'))
                                <button type="submit" class="btn btn-primary" style="width: 48%;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 0 0 -14 0"/>
                                        <path d="M21 21l-6 -6"/>
                                    </svg>
                                    Поиск
                                </button>
                                <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary" style="width: 48%;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M6 6l12 12"/>
                                        <path d="M6 18l12 -12"/>
                                    </svg>
                                    Очистить
                                </a>
                            @else
                                <button type="submit" class="btn btn-primary w-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 0 0 -14 0"/>
                                        <path d="M21 21l-6 -6"/>
                                    </svg>
                                    Поиск
                                </button>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Posts Table -->
        <div class="card">
            <div class="card-body">
                @if($posts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Посты для публикации</th>
                                    <th>Статус</th>
                                    <th>Хронология</th>
                                    <th class="w-1">Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($posts as $post)
                                <tr>
                                    <td>
                                        <div class="d-flex py-1 align-items-center">
                                            <div class="flex-fill">
                                                <div class="font-weight-medium">{{ Str::limit($post->title, 50) }}</div>
                                                <div class="text-muted">{{ Str::limit($post->content, 100) }}</div>
                                                @if($post->targetTgChannel)
                                                    <div class="text-success small">Канал: {{ $post->targetTgChannel->name }}</div>
                                                @else
                                                    <div class="text-muted small">Канал: не указан</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($post->is_draft)
                                            <span class="badge bg-warning">Черновик</span>
                                        @elseif($post->published_at)
                                            <span class="badge bg-success">Опубликован</span>
                                        @else
                                            <span class="badge bg-info">Ожидает публикации</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-muted small">
                                            <div>Создание: {{ $post->created_at->format('d.m.Y H:i') }}</div>
                                            <div>Изменение: {{ $post->updated_at->format('d.m.Y H:i') }}</div>
                                            @if($post->publish_time)
                                            <div>Публикация план.: {{ $post->publish_time->format('d.m.Y H:i') }}</div>
                                            @endif
                                            @if($post->published_at)
                                            <div>Публикация факт.: {{ $post->published_at->format('d.m.Y H:i') }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-list flex-nowrap">
                                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center justify-content-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                    <path d="M16 5l3 3"/>
                                                </svg>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm d-flex align-items-center justify-content-center" onclick="showDeleteModal({{ $post->id }}, '{{ addslashes($post->title) }}')">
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

                    <!-- Pagination -->
                    @if($posts->hasPages())
                    <div class="card-footer">
                        {{ $posts->links() }}
                    </div>
                    @endif
                @else
                    <div class="empty">
                        <div class="empty-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <p class="empty-title">Нет постов</p>
                        <p class="empty-subtitle">
                            Начните с создания первого поста для публикации.
                        </p>
                        <div class="empty-action">
                            <button type="button" class="btn btn-primary" onclick="showCreatePostModal()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 4v16m8-8H4"/>
                                </svg>
                                Создать пост
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Create Post Modal -->
<div class="modal modal-blur fade" id="createPostModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-primary"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-primary icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 4v16m8-8H4"/>
                </svg>
                <h3>Создать новый пост?</h3>
                <div class="text-muted">Вы хотите создать новый пост для публикации? После создания вы сможете отредактировать его содержимое.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn w-100" data-bs-dismiss="modal">
                                Отмена
                            </button>
                        </div>
                        <div class="col">
                            <form id="createPostForm" method="POST" action="{{ route('posts.store') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">
                                    Создать
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal modal-blur fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 9v2m0 4v.01"/>
                    <path d="M5 19h14a2 2 0 0 0 1.84 -2.75L13.74 4a2 2 0 0 0 -3.5 0l-7.1 12.25A2 2 0 0 0 4.89 19"/>
                </svg>
                <h3>Удалить пост?</h3>
                <div class="text-muted">Вы уверены, что хотите удалить пост <strong id="postTitle"></strong>? Это действие нельзя отменить.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn w-100" data-bs-dismiss="modal">
                                Отмена
                            </button>
                        </div>
                        <div class="col">
                            <form id="deleteForm" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    Удалить
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showCreatePostModal() {
    // Show the create post modal
    const modal = new bootstrap.Modal(document.getElementById('createPostModal'));
    modal.show();
}

function showDeleteModal(postId, postTitle) {
    // Set the post title in the modal
    document.getElementById('postTitle').textContent = postTitle;

    // Set the form action to the correct delete route
    document.getElementById('deleteForm').action = `/posts/${postId}`;

    // Show the modal
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>
@endsection
