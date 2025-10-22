@extends('layouts.admin')

@section('title', 'Каналы')
@section('description', 'Управление целевыми Telegram каналами')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Create Button -->
        <div class="mb-3 d-flex justify-content-end">
            <a href="{{ route('target-channels.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 4v16m8-8H4"/>
                </svg>
                Добавить новый
            </a>
        </div>

        <!-- Search and Filters -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('target-channels.index') }}" class="row g-2">
                    <div class="col-md-8">
                        <input type="text" name="search" class="form-control w-100" placeholder="Поиск по названию, описанию, ссылке, ID канала..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select w-100">
                            <option value="">Все каналы</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Активные</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Неактивные</option>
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
                                <a href="{{ route('target-channels.index') }}" class="btn btn-outline-secondary" style="width: 48%;">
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

        <!-- Channels Table -->
        <div class="card">
            <div class="card-body">
                @if($channels->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Канал</th>
                                    <th>Превью канал</th>
                                    <th>Источники</th>
                                    <th>Хронология</th>
                                    <th class="w-1">Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($channels as $channel)
                                <tr>
                                    <td>
                                        <div class="d-flex py-1 align-items-center">
                                            <div class="me-2">
                                                <div class="status-indicator {{ $channel->is_active ? 'bg-success' : 'bg-secondary' }}"></div>
                                            </div>
                                            <div class="flex-fill">
                                                <div class="font-weight-medium">{{ $channel->name }}</div>
                                                @if($channel->description)
                                                <div class="text-muted small">{{ Str::limit($channel->description, 50) }}</div>
                                                @endif
                                                @if($channel->link)
                                                <div class="small">
                                                    <a href="{{ $channel->link }}" target="_blank" class="text-primary">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M10 14a3.5 3.5 0 0 0 5 0l4 -4a3.5 3.5 0 0 0 -5 -5l-.5 .5"/>
                                                            <path d="M14 10a3.5 3.5 0 0 0 -5 0l-4 4a3.5 3.5 0 0 0 5 5l.5 -.5"/>
                                                        </svg>
                                                        Перейти
                                                    </a>
                                                </div>
                                                @endif
                                                @if($channel->channel_id)
                                                <div class="text-muted small">ID: {{ $channel->channel_id }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($channel->preview_name)
                                            <div class="d-flex py-1 align-items-center">
                                                <div class="me-2">
                                                    <div class="status-indicator {{ $channel->preview_is_active ? 'bg-info' : 'bg-secondary' }}"></div>
                                                </div>
                                                <div class="flex-fill">
                                                    <div class="font-weight-medium">{{ $channel->preview_name }}</div>
                                                    @if($channel->preview_description)
                                                    <div class="text-muted small">{{ Str::limit($channel->preview_description, 50) }}</div>
                                                    @endif
                                                    @if($channel->preview_link)
                                                    <div class="small">
                                                        <a href="{{ $channel->preview_link }}" target="_blank" class="text-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M10 14a3.5 3.5 0 0 0 5 0l4 -4a3.5 3.5 0 0 0 -5 -5l-.5 .5"/>
                                                                <path d="M14 10a3.5 3.5 0 0 0 -5 0l-4 4a3.5 3.5 0 0 0 5 5l.5 -.5"/>
                                                            </svg>
                                                            Перейти
                                                        </a>
                                                    </div>
                                                    @endif
                                                    @if($channel->preview_channel_id)
                                                    <div class="text-muted small">ID: {{ $channel->preview_channel_id }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-info">{{ $channel->content_sources_count }}</span>
                                            @if($channel->content_sources_count > 0)
                                                <a href="{{ route('target-channels.edit', $channel) }}#content-sources" class="btn btn-sm btn-outline-primary ms-2" title="Просмотреть источники">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-muted small">
                                            <div class="mb-1">
                                                <strong>Создан:</strong><br>
                                                {{ $channel->created_at->format('d.m.Y H:i') }}
                                            </div>
                                            @if($channel->updated_at->ne($channel->created_at))
                                            <div>
                                                <strong>Обновлен:</strong><br>
                                                {{ $channel->updated_at->format('d.m.Y H:i') }}
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-list flex-nowrap">
                                            <a href="{{ route('target-channels.edit', $channel) }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center justify-content-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                    <path d="M16 5l3 3"/>
                                                </svg>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm d-flex align-items-center justify-content-center" onclick="showDeleteModal({{ $channel->id }}, '{{ addslashes($channel->name) }}')">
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
                    @if($channels->hasPages())
                    <div class="card-footer">
                        {{ $channels->links() }}
                    </div>
                    @endif
                @else
                    <div class="empty">
                        <div class="empty-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M9 12l2 2l4 -4"/>
                                <path d="M21 12c.552 0 1 -.448 1 -1s-.448 -1 -1 -1h-3.5l-1.5 -1.5l-1.5 1.5h-3.5c-.552 0 -1 .448 -1 1s.448 1 1 1h3.5l1.5 1.5l1.5 -1.5h3.5z"/>
                            </svg>
                        </div>
                        <p class="empty-title">Нет каналов</p>
                        <p class="empty-subtitle">
                            Начните с добавления первого целевого канала.
                        </p>
                        <div class="empty-action">
                            <a href="{{ route('target-channels.create') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 4v16m8-8H4"/>
                                </svg>
                                Добавить канал
                            </a>
                        </div>
                    </div>
                @endif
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
                <h3>Удалить канал?</h3>
                <div class="text-muted">Вы уверены, что хотите удалить канал <strong id="channelTitle"></strong>? Это действие нельзя отменить.</div>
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
function showDeleteModal(channelId, channelTitle) {
    // Set the channel title in the modal
    document.getElementById('channelTitle').textContent = channelTitle;
    
    // Set the form action to the correct delete route
    document.getElementById('deleteForm').action = `/target-channels/${channelId}`;
    
    // Show the modal
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>

<style>
.status-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}

.status-indicator.bg-success {
    background-color: #28a745 !important;
}

.status-indicator.bg-info {
    background-color: #17a2b8 !important;
}

.status-indicator.bg-secondary {
    background-color: #6c757d !important;
}
</style>
@endsection