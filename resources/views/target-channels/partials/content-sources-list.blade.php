<div class="content-sources-section">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Источники контента</h4>
        <button type="button" class="btn btn-primary btn-sm" onclick="showCreateSourceModal()">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 4v16m8-8H4"/>
            </svg>
            Добавить новый
        </button>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('content-sources.index', $target_channel) }}" class="row g-2" id="sourcesSearchForm">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Поиск по названию или ссылке..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select form-select-sm">
                        <option value="">Все типы</option>
                        @foreach(config('content_sources.types') as $key => $label)
                            <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Все статусы</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Активные</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Неактивные</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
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

    <!-- Sources Table -->
    <div class="card">
        <div class="card-body">
            @if($sources->count() > 0)
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>Название</th>
                                <th>Тип</th>
                                <th>Ссылка</th>
                                <th>Статус</th>
                                <th>Создан</th>
                                <th class="w-1">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sources as $source)
                            <tr>
                                <td>
                                    <div class="font-weight-medium">{{ $source->name }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $source->type_name }}</span>
                                </td>
                                <td>
                                    <a href="{{ $source->link }}" target="_blank" class="text-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M10 14a3.5 3.5 0 0 0 5 0l4 -4a3.5 3.5 0 0 0 -5 -5l-.5 .5"/>
                                            <path d="M14 10a3.5 3.5 0 0 0 -5 0l-4 4a3.5 3.5 0 0 0 5 5l.5 -.5"/>
                                        </svg>
                                        {{ Str::limit($source->link, 30) }}
                                    </a>
                                </td>
                                <td>
                                    @if($source->is_active)
                                        <span class="badge bg-success">Активный</span>
                                    @else
                                        <span class="badge bg-secondary">Неактивный</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-muted small">
                                        {{ $source->created_at->format('d.m.Y H:i') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <button type="button" class="btn btn-outline-secondary btn-sm d-flex align-items-center justify-content-center" onclick="showEditSourceModal({{ $source->id }})">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                <path d="M16 5l3 3"/>
                                            </svg>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm d-flex align-items-center justify-content-center" onclick="showDeleteSourceModal({{ $source->id }}, '{{ addslashes($source->name) }}')">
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
                @if($sources->hasPages())
                <div class="card-footer">
                    {{ $sources->links() }}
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
                    <p class="empty-title">Нет источников контента</p>
                    <p class="empty-subtitle">
                        Начните с добавления первого источника контента для этого канала.
                    </p>
                    <div class="empty-action">
                        <button type="button" class="btn btn-primary" onclick="showCreateSourceModal()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 4v16m8-8H4"/>
                            </svg>
                            Добавить источник
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
