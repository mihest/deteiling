@extends('layouts.app')

@section('title', 'Панель администратора | Управление доступом')

@section('content')
    @include('profile.admin._styles')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-admin')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Управление доступом</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Управление доступом</h1>
                    <a href="{{ route('logout') }}" class="btn btn-outline-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

                {{-- Из макета Системный администратор_Личный кабинет/index_3.html --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0 fw-semibold">Генерация учетных данных</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="employeeSelect" class="form-label">Выберите сотрудника</label>
                                <select class="form-select" id="employeeSelect">
                                    <option value="">Выберите сотрудника</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="passwordLength" class="form-label">Длина пароля</label>
                                <input type="number" class="form-control" id="passwordLength" value="12" min="8" max="20">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="generatedLogin" class="form-label">Логин</label>
                                <input type="text" class="form-control password-field" id="generatedLogin" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="generatedPassword" class="form-label">Пароль</label>
                                <div class="input-group">
                                    <input type="text" class="form-control password-field" id="generatedPassword" readonly>
                                    <button class="btn btn-outline-secondary" type="button" id="generatePasswordBtn">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                    <button class="btn btn-outline-primary" type="button" id="copyPasswordBtn">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-success" id="saveCredentialsBtn">
                                <i class="bi bi-check-circle me-2"></i>Сохранить учетные данные
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0 fw-semibold">Сброс паролей</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Сотрудник</th>
                                        <th>Должность</th>
                                        <th>Последний вход</th>
                                        <th>Статус пароля</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody id="passwordResetTable">
                                    <!-- Таблица сброса паролей будет загружена динамически -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection
