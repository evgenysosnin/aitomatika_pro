@extends('layouts.admin')

@section('title', 'Тест Tabler')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Тест Tabler</h2>
                        <div class="text-muted mt-1">Проверка работы Tabler компонентов</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Test Cards -->
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Тестовая карточка</h3>
                    </div>
                    <div class="card-body">
                        <p>Это тестовая карточка для проверки стилей Tabler.</p>
                        <button class="btn btn-primary">Кнопка</button>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Алерт</h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success" role="alert">
                            <h4 class="alert-title">Успех!</h4>
                            <div class="text-muted">Tabler работает корректно.</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Таблица</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Значение</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Tabler CSS</td>
                                    <td><span class="badge bg-green">Загружен</span></td>
                                </tr>
                                <tr>
                                    <td>Bootstrap JS</td>
                                    <td><span class="badge bg-green">Загружен</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Test Buttons -->
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">Тест кнопок</h3>
            </div>
            <div class="card-body">
                <div class="btn-list">
                    <button class="btn btn-primary">Primary</button>
                    <button class="btn btn-secondary">Secondary</button>
                    <button class="btn btn-success">Success</button>
                    <button class="btn btn-danger">Danger</button>
                    <button class="btn btn-warning">Warning</button>
                    <button class="btn btn-info">Info</button>
                </div>
            </div>
        </div>

        <!-- Test Modal -->
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">Тест модального окна</h3>
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#testModal">
                    Открыть модальное окно
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Test Modal -->
<div class="modal modal-blur fade" id="testModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Тестовое модальное окно</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Это тестовое модальное окно для проверки работы Bootstrap и Tabler.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                <button type="button" class="btn btn-primary">Сохранить</button>
            </div>
        </div>
    </div>
</div>
@endsection
