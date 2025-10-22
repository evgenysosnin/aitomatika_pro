@extends('layouts.admin')

@section('title', 'Редактировать пользователя: ' . $user->name)
@section('description', 'Редактирование данных пользователя')

@section('breadcrumb')
    <span class="text-muted">/</span>
    <a href="{{ route('users.index') }}" class="text-muted">Пользователи</a>
    <span class="text-muted">/</span>
    <span>{{ $user->name }}</span>
    <span class="text-muted">/</span>
    <span>Редактировать</span>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Header -->
        <div class="page-header d-print-none mb-3">
            <div class="container-fluid">
                <div class="row g-2 align-items-center">
                    <div class="col-12">
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M15 6l-6 6l6 6"/>
                                </svg>
                                Назад к списку
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="card mx-3">
            <div class="card-body">
                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Name -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Имя *</label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Новый пароль</label>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Оставьте пустым, чтобы не изменять">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-hint">Оставьте пустым, чтобы не изменять пароль</div>
                        </div>

                        <!-- Password Confirmation -->
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                            <input type="password" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   class="form-control"
                                   placeholder="Подтвердите новый пароль">
                        </div>
                    </div>

                    <!-- Admin Checkbox -->
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" 
                                   id="is_admin" 
                                   name="is_admin" 
                                   value="1"
                                   {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}
                                   class="form-check-input">
                            <label for="is_admin" class="form-check-label">Администратор</label>
                        </div>
                    </div>

                    <!-- Current Info -->
                    <div class="card mt-3">
                        <div class="card-header">
                            <h3 class="card-title">Текущая информация</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <span class="text-muted">Дата регистрации:</span>
                                        <span class="ms-2">{{ $user->created_at->format('d.m.Y H:i') }}</span>
                                    </div>
                                    <div class="mb-2">
                                        <span class="text-muted">Последнее обновление:</span>
                                        <span class="ms-2">{{ $user->updated_at->format('d.m.Y H:i') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <span class="text-muted">Email подтвержден:</span>
                                        <span class="ms-2">
                                            @if($user->email_verified_at)
                                                <span class="badge bg-success">Да</span>
                                            @else
                                                <span class="badge bg-danger">Нет</span>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="mb-2">
                                        <span class="text-muted">Статус:</span>
                                        <span class="ms-2">
                                            @if($user->is_admin)
                                                <span class="badge bg-primary">Администратор</span>
                                            @else
                                                <span class="badge bg-secondary">Пользователь</span>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-footer">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            Отмена
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Сохранить изменения
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
