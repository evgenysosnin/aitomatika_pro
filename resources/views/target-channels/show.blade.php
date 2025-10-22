@extends('layouts.admin')

@section('title', 'Просмотр канала')
@section('description', 'Детальная информация о канале')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $target_channel->name }}</h3>
                <div class="card-actions">
                    <a href="{{ route('target-channels.edit', $target_channel) }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                            <path d="M16 5l3 3"/>
                        </svg>
                        Редактировать
                    </a>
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
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Название канала</label>
                            <div class="form-control-plaintext">{{ $target_channel->name }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Статус</label>
                            <div class="form-control-plaintext">
                                @if($target_channel->is_active)
                                    <span class="badge bg-success">Активный</span>
                                @else
                                    <span class="badge bg-secondary">Неактивный</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                @if($target_channel->channel_id)
                <div class="mb-3">
                    <label class="form-label">ID канала</label>
                    <div class="form-control-plaintext">
                        <code>{{ $target_channel->channel_id }}</code>
                    </div>
                </div>
                @endif

                @if($target_channel->description)
                <div class="mb-3">
                    <label class="form-label">Описание</label>
                    <div class="form-control-plaintext">{{ $target_channel->description }}</div>
                </div>
                @endif

                @if($target_channel->link)
                <div class="mb-3">
                    <label class="form-label">Ссылка на канал</label>
                    <div class="form-control-plaintext">
                        <a href="{{ $target_channel->link }}" target="_blank" class="text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 14a3.5 3.5 0 0 0 5 0l4 -4a3.5 3.5 0 0 0 -5 -5l-.5 .5"/>
                                <path d="M14 10a3.5 3.5 0 0 0 -5 0l-4 4a3.5 3.5 0 0 0 5 5l.5 -.5"/>
                            </svg>
                            {{ $target_channel->link }}
                        </a>
                    </div>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Дата создания</label>
                            <div class="form-control-plaintext">{{ $target_channel->created_at->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Последнее обновление</label>
                            <div class="form-control-plaintext">{{ $target_channel->updated_at->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
