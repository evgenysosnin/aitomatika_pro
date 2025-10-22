@extends('layouts.admin')

@section('title', 'Настройки')
@section('description', 'Управление настройками системы')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Last Updated Info -->
        @if($settings->updatedByUser)
            <div class="alert alert-info mb-3">
                <div class="d-flex">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 9v2m0 4v.01"/>
                            <path d="M5 19h14a2 2 0 002 -2v-6a2 2 0 00-2 -2H5a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        Последнее обновление:
                        <strong>{{ $settings->updated_at->format('d.m.Y H:i') }}</strong>
                        пользователем
                        <strong>{{ $settings->updatedByUser->name }}</strong>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('settings.update') }}">
            @csrf
            @method('PUT')

            <!-- General App Settings -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 00-2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 00-1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 001.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z"/>
                            <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/>
                        </svg>
                        Общие настройки
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="app_name" class="form-label">Название приложения <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="app_name"
                                   name="app_name"
                                   value="{{ old('app_name', $settings->app_name) }}"
                                   class="form-control @error('app_name') is-invalid @enderror"
                                   required>
                            @error('app_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Это название будет отображаться в боковом меню и на странице входа</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="welcome_message" class="form-label">Приветствие</label>
                            <textarea id="welcome_message"
                                      name="welcome_message"
                                      class="form-control @error('welcome_message') is-invalid @enderror"
                                      rows="3">{{ old('welcome_message', $settings->welcome_message) }}</textarea>
                            @error('welcome_message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Сообщение будет отображаться на странице входа в систему</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- OpenAI Settings -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 3l2 4l4 2l-4 2l-2 4l-2-4l-4-2l4-2z"/>
                        </svg>
                        OpenAI
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="openai_api_key" class="form-label">OPENAI_API_KEY</label>
                            <div class="input-group">
                                <input type="text"
                                       id="openai_api_key"
                                       name="openai_api_key"
                                       value="{{ old('openai_api_key', $settings->openai_api_key) }}"
                                       class="form-control @error('openai_api_key') is-invalid @enderror">
                                <button type="button"
                                        onclick="copyToClipboard('openai_api_key')"
                                        class="btn btn-outline-secondary"
                                        type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('openai_api_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="openai_organization_id" class="form-label">OPENAI_ORGANIZATION</label>
                            <div class="input-group">
                                <input type="text"
                                       id="openai_organization_id"
                                       name="openai_organization_id"
                                       value="{{ old('openai_organization_id', $settings->openai_organization_id) }}"
                                       class="form-control @error('openai_organization_id') is-invalid @enderror">
                                <button type="button"
                                        onclick="copyToClipboard('openai_organization_id')"
                                        class="btn btn-outline-secondary"
                                        type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('openai_organization_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cloudinary Settings -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M6 19h12a3 3 0 0 0 0 -6a5 5 0 0 0 -9 -3a4 4 0 0 0 -3 9z"/>
                        </svg>
                        Cloudinary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cloudinary_cloud_name" class="form-label">CLOUDINARY_CLOUD_NAME</label>
                            <div class="input-group">
                                <input type="text"
                                       id="cloudinary_cloud_name"
                                       name="cloudinary_cloud_name"
                                       value="{{ old('cloudinary_cloud_name', $settings->cloudinary_cloud_name) }}"
                                       class="form-control @error('cloudinary_cloud_name') is-invalid @enderror">
                                <button type="button"
                                        onclick="copyToClipboard('cloudinary_cloud_name')"
                                        class="btn btn-outline-secondary"
                                        type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('cloudinary_cloud_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="cloudinary_api_key" class="form-label">CLOUDINARY_API_KEY</label>
                            <div class="input-group">
                                <input type="text"
                                       id="cloudinary_api_key"
                                       name="cloudinary_api_key"
                                       value="{{ old('cloudinary_api_key', $settings->cloudinary_api_key) }}"
                                       class="form-control @error('cloudinary_api_key') is-invalid @enderror">
                                <button type="button"
                                        onclick="copyToClipboard('cloudinary_api_key')"
                                        class="btn btn-outline-secondary"
                                        type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('cloudinary_api_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="cloudinary_api_secret" class="form-label">CLOUDINARY_API_SECRET</label>
                            <div class="input-group">
                                <input type="text"
                                       id="cloudinary_api_secret"
                                       name="cloudinary_api_secret"
                                       value="{{ old('cloudinary_api_secret', $settings->cloudinary_api_secret) }}"
                                       class="form-control @error('cloudinary_api_secret') is-invalid @enderror">
                                <button type="button"
                                        onclick="copyToClipboard('cloudinary_api_secret')"
                                        class="btn btn-outline-secondary"
                                        type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('cloudinary_api_secret')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Unsplash Settings -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <rect x="5" y="3" width="14" height="6" rx="1"/>
                            <path d="M5 14m0 1a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v6h-14z"/>
                        </svg>
                        Unsplash
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="unsplash_app_id" class="form-label">Application ID</label>
                            <div class="input-group">
                                <input type="text"
                                       id="unsplash_app_id"
                                       name="unsplash_app_id"
                                       value="{{ old('unsplash_app_id', $settings->unsplash_app_id) }}"
                                       class="form-control @error('unsplash_app_id') is-invalid @enderror">
                                <button type="button"
                                        onclick="copyToClipboard('unsplash_app_id')"
                                        class="btn btn-outline-secondary"
                                        type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('unsplash_app_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="unsplash_access_key" class="form-label">Access Key</label>
                            <div class="input-group">
                                <input type="text"
                                       id="unsplash_access_key"
                                       name="unsplash_access_key"
                                       value="{{ old('unsplash_access_key', $settings->unsplash_access_key) }}"
                                       class="form-control @error('unsplash_access_key') is-invalid @enderror">
                                <button type="button"
                                        onclick="copyToClipboard('unsplash_access_key')"
                                        class="btn btn-outline-secondary"
                                        type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('unsplash_access_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="unsplash_secret_key" class="form-label">Secret Key</label>
                            <div class="input-group">
                                <input type="text"
                                       id="unsplash_secret_key"
                                       name="unsplash_secret_key"
                                       value="{{ old('unsplash_secret_key', $settings->unsplash_secret_key) }}"
                                       class="form-control @error('unsplash_secret_key') is-invalid @enderror">
                                <button type="button"
                                        onclick="copyToClipboard('unsplash_secret_key')"
                                        class="btn btn-outline-secondary"
                                        type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('unsplash_secret_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- ImageKit.io Settings -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <path d="M8 8h8"/>
                            <path d="M8 12h8"/>
                            <path d="M8 16h5"/>
                        </svg>
                        ImageKit.io
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="imagekit_public_key" class="form-label">Public Key</label>
                            <div class="input-group">
                                <input type="text"
                                       id="imagekit_public_key"
                                       name="imagekit_public_key"
                                       value="{{ old('imagekit_public_key', $settings->imagekit_public_key) }}"
                                       class="form-control @error('imagekit_public_key') is-invalid @enderror">
                                <button type="button"
                                        onclick="copyToClipboard('imagekit_public_key')"
                                        class="btn btn-outline-secondary"
                                        type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('imagekit_public_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="imagekit_private_key" class="form-label">Private Key</label>
                            <div class="input-group">
                                <input type="text"
                                       id="imagekit_private_key"
                                       name="imagekit_private_key"
                                       value="{{ old('imagekit_private_key', $settings->imagekit_private_key) }}"
                                       class="form-control @error('imagekit_private_key') is-invalid @enderror">
                                <button type="button"
                                        onclick="copyToClipboard('imagekit_private_key')"
                                        class="btn btn-outline-secondary"
                                        type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('imagekit_private_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="imagekit_endpoint_url" class="form-label">End-point</label>
                            <div class="input-group">
                                <input type="url"
                                       id="imagekit_endpoint_url"
                                       name="imagekit_endpoint_url"
                                       value="{{ old('imagekit_endpoint_url', $settings->imagekit_endpoint_url) }}"
                                       class="form-control @error('imagekit_endpoint_url') is-invalid @enderror"
                                       placeholder="https://ik.imagekit.io/your_imagekit_id/">
                                <button type="button"
                                        onclick="copyToClipboard('imagekit_endpoint_url')"
                                        class="btn btn-outline-secondary"
                                        type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('imagekit_endpoint_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">URL endpoint для вашего ImageKit аккаунта</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M7 12l3-3l3 3l4-4"/>
                        <path d="M8 21l4-4l4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                    </svg>
                    Сохранить настройки
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function copyToClipboard(inputId) {
    const input = document.getElementById(inputId);
    const value = input.value;

    if (value) {
        navigator.clipboard.writeText(value).then(function() {
            // Показываем уведомление об успешном копировании
            const button = document.querySelector(`[onclick="copyToClipboard('${inputId}')"]`);
            const originalHTML = button.innerHTML;
            button.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 13l4 4L19 7"/></svg>';
            button.classList.add('btn-success');

            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.classList.remove('btn-success');
            }, 2000);
        }).catch(function(err) {
            console.error('Ошибка копирования: ', err);
            alert('Не удалось скопировать в буфер обмена');
        });
    } else {
        alert('Поле пустое');
    }
}
</script>
@endsection
