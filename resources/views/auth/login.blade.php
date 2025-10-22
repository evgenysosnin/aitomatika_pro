@extends('layouts.auth')

@section('title', 'Вход в ' . \App\Models\Setting::getInstance()->app_name)

@section('content')
<div class="text-center mb-4">
    <a href="{{ url('/') }}" class="navbar-brand navbar-brand-autodark">
        <h1 class="h2 mb-0">{{ \App\Models\Setting::getInstance()->app_name }}</h1>
    </a>
</div>

<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 text-center mb-4">{{ \App\Models\Setting::getInstance()->welcome_message ?: 'Вход в систему' }}</h2>

        <form method="POST" action="{{ route('login') }}" autocomplete="off" novalidate>
            @csrf
            
            <!-- Email Field -->
            <div class="mb-3">
                <label class="form-label" for="email">Email адрес</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    placeholder="admin@example.com"
                    value="{{ old('email') }}"
                    autocomplete="off"
                    required 
                    autofocus
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="mb-2">
                <label class="form-label" for="password">Пароль</label>
                <div class="input-group input-group-flat">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        placeholder="••••••••"
                        autocomplete="off"
                        required
                    >
                    <span class="input-group-text">
                        <a href="#" class="link-secondary" title="Показать пароль" data-bs-toggle="tooltip">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                            </svg>
                        </a>
                    </span>
                </div>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="mb-2">
                <label class="form-check">
                    <input 
                        type="checkbox" 
                        id="remember" 
                        name="remember" 
                        class="form-check-input"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <span class="form-check-label">Запомнить меня</span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/>
                        <path d="M7 12h14l-3 -3m0 6l3 -3"/>
                    </svg>
                    Войти
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Back to Home -->
<div class="text-center text-muted mt-3">
    <a href="{{ url('/') }}" class="btn btn-link">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M9 6l6 6l-6 6"/>
        </svg>
        Вернуться на главную
    </a>
</div>
@endsection