@extends('layouts.admin')

@section('title', 'Редактировать канал')
@section('description', 'Редактирование целевого Telegram канала')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Редактировать канал</h3>
                <div class="card-actions">
                    <a href="{{ route('target-channels.index') }}" class="btn btn-outline-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 6l6 6l-6 6"/>
                        </svg>
                        Назад к списку
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('target-channels.update', $target_channel) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Название канала</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $target_channel->name) }}" placeholder="Введите название канала" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">ID канала</label>
                                <input type="text" name="channel_id" class="form-control @error('channel_id') is-invalid @enderror" 
                                       value="{{ old('channel_id', $target_channel->channel_id) }}" placeholder="Например: -1001234567890">
                                @error('channel_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-hint">Уникальный идентификатор канала в Telegram</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="3" placeholder="Краткое описание канала">{{ old('description', $target_channel->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ссылка на канал</label>
                        <input type="url" name="link" class="form-control @error('link') is-invalid @enderror" 
                               value="{{ old('link', $target_channel->link) }}" placeholder="https://t.me/channel_name">
                        @error('link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-hint">Прямая ссылка на канал в Telegram</div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" 
                                   value="1" {{ old('is_active', $target_channel->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Активный канал
                            </label>
                        </div>
                        <div class="form-hint">Активные каналы используются для публикации постов</div>
                    </div>

                    <!-- Horizontal Divider -->
                    <hr class="my-4">

                    <!-- Preview Channel Section -->
                    <h4 class="mb-3">Канал предварительного просмотра</h4>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Название канала</label>
                                <input type="text" name="preview_name" class="form-control @error('preview_name') is-invalid @enderror" 
                                       value="{{ old('preview_name', $target_channel->preview_name) }}" placeholder="Введите название канала предварительного просмотра">
                                @error('preview_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">ID канала</label>
                                <input type="text" name="preview_channel_id" class="form-control @error('preview_channel_id') is-invalid @enderror" 
                                       value="{{ old('preview_channel_id', $target_channel->preview_channel_id) }}" placeholder="Например: -1001234567890">
                                @error('preview_channel_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-hint">Уникальный идентификатор канала предварительного просмотра в Telegram</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea name="preview_description" class="form-control @error('preview_description') is-invalid @enderror" 
                                  rows="3" placeholder="Краткое описание канала предварительного просмотра">{{ old('preview_description', $target_channel->preview_description) }}</textarea>
                        @error('preview_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ссылка на канал</label>
                        <input type="url" name="preview_link" class="form-control @error('preview_link') is-invalid @enderror" 
                               value="{{ old('preview_link', $target_channel->preview_link) }}" placeholder="https://t.me/preview_channel_name">
                        @error('preview_link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-hint">Прямая ссылка на канал предварительного просмотра в Telegram</div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="preview_is_active" class="form-check-input" id="preview_is_active" 
                                   value="1" {{ old('preview_is_active', $target_channel->preview_is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="preview_is_active">
                                Активный канал
                            </label>
                        </div>
                        <div class="form-hint">Активные каналы предварительного просмотра используются для тестирования постов</div>
                    </div>

                    <!-- Horizontal Divider -->
                    <hr class="my-4">

                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10"/>
                            </svg>
                            Сохранить изменения
                        </button>
                        <a href="{{ route('target-channels.index') }}" class="btn btn-outline-secondary">
                            Отмена
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Content Sources Section -->
    <div class="row mt-4" id="content-sources">
        <div class="col-12">
            <div id="content-sources-container">
                @include('target-channels.partials.content-sources-list', ['sources' => $target_channel->contentSources()->paginate(10), 'target_channel' => $target_channel])
            </div>
        </div>
    </div>
</div>

<!-- Create Source Modal -->
<div class="modal modal-blur fade" id="createSourceModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-primary"></div>
            <div class="modal-body">
                <h3 class="modal-title mb-3">Добавить источник контента</h3>
                <form id="createSourceForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Название источника</label>
                                <input type="text" name="name" class="form-control" placeholder="Введите название источника" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Тип источника</label>
                                <select name="type" class="form-select" required>
                                    <option value="">Выберите тип</option>
                                    @foreach(config('content_sources.types') as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Ссылка</label>
                        <input type="url" name="link" class="form-control" placeholder="https://example.com" required>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="create_is_active" value="1" checked>
                            <label class="form-check-label" for="create_is_active">
                                Активный источник
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-primary" onclick="submitCreateSource()">Создать</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Source Modal -->
<div class="modal modal-blur fade" id="editSourceModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-primary"></div>
            <div class="modal-body">
                <h3 class="modal-title mb-3">Редактировать источник контента</h3>
                <form id="editSourceForm">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Название источника</label>
                                <input type="text" name="name" class="form-control" placeholder="Введите название источника" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label required">Тип источника</label>
                                <select name="type" class="form-select" required>
                                    <option value="">Выберите тип</option>
                                    @foreach(config('content_sources.types') as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Ссылка</label>
                        <input type="url" name="link" class="form-control" placeholder="https://example.com" required>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="edit_is_active" value="1">
                            <label class="form-check-label" for="edit_is_active">
                                Активный источник
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-primary" onclick="submitEditSource()">Сохранить</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Source Modal -->
<div class="modal modal-blur fade" id="deleteSourceModal" tabindex="-1" role="dialog" aria-hidden="true">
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
                <h3>Удалить источник?</h3>
                <div class="text-muted">Вы уверены, что хотите удалить источник <strong id="sourceName"></strong>? Это действие нельзя отменить.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn w-100" data-bs-dismiss="modal">Отмена</button>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-danger w-100" onclick="confirmDeleteSource()">Удалить</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentSourceId = null;

function showCreateSourceModal() {
    document.getElementById('createSourceForm').reset();
    document.getElementById('create_is_active').checked = true;
    const modal = new bootstrap.Modal(document.getElementById('createSourceModal'));
    modal.show();
}

function showEditSourceModal(sourceId) {
    currentSourceId = sourceId;
    
    fetch(`/content-sources/${sourceId}/edit`)
        .then(response => response.json())
        .then(data => {
            const form = document.getElementById('editSourceForm');
            form.querySelector('input[name="name"]').value = data.source.name;
            form.querySelector('input[name="link"]').value = data.source.link;
            form.querySelector('select[name="type"]').value = data.source.type;
            form.querySelector('input[name="is_active"]').checked = data.source.is_active;
            
            const modal = new bootstrap.Modal(document.getElementById('editSourceModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Ошибка при загрузке данных источника', 'error');
        });
}

function showDeleteSourceModal(sourceId, sourceName) {
    currentSourceId = sourceId;
    document.getElementById('sourceName').textContent = sourceName;
    const modal = new bootstrap.Modal(document.getElementById('deleteSourceModal'));
    modal.show();
}

function submitCreateSource() {
    const form = document.getElementById('createSourceForm');
    const formData = new FormData(form);
    
    fetch(`/target-channels/{{ $target_channel->id }}/content-sources`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('createSourceModal')).hide();
            loadContentSources();
        } else {
            showToast(data.message || 'Ошибка при создании источника', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Ошибка при создании источника', 'error');
    });
}

function submitEditSource() {
    const form = document.getElementById('editSourceForm');
    const formData = new FormData(form);
    
    fetch(`/content-sources/${currentSourceId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-HTTP-Method-Override': 'PUT'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('editSourceModal')).hide();
            loadContentSources();
        } else {
            showToast(data.message || 'Ошибка при обновлении источника', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Ошибка при обновлении источника', 'error');
    });
}

function confirmDeleteSource() {
    fetch(`/content-sources/${currentSourceId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-HTTP-Method-Override': 'DELETE'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('deleteSourceModal')).hide();
            loadContentSources();
        } else {
            showToast(data.message || 'Ошибка при удалении источника', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Ошибка при удалении источника', 'error');
    });
}

function loadContentSources() {
    const form = document.getElementById('sourcesSearchForm');
    const formData = new FormData(form);
    
    fetch(`/target-channels/{{ $target_channel->id }}/content-sources?${new URLSearchParams(formData)}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('content-sources-container').innerHTML = data.html;
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Handle search form submission
document.getElementById('sourcesSearchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    loadContentSources();
});
</script>
@endsection
