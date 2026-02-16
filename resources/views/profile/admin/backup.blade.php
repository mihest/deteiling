@extends('layouts.app')

@section('title', 'Панель администратора | Резервное копирование')

@section('content')
    @include('profile.admin._styles')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-admin')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Резервное копирование</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Резервное копирование</h1>
                    <a href="{{ route('logout') }}" class="btn btn-outline-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

                {{-- Из макета Системный администратор_Личный кабинет/index_3.html --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-semibold">Управление резервными копиями</h5>
                        <div>
                            <button class="btn btn-success me-2" id="createBackupBtn">
                                <i class="bi bi-plus-circle me-2"></i>Создать резервную копию
                            </button>
                            <button class="btn btn-outline-primary" id="scheduleBackupBtn" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                                <i class="bi bi-clock me-2"></i>Настроить расписание
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="backupList">
                            <!-- Список резервных копий будет загружен динамически -->
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0 fw-semibold">Восстановление системы</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Внимание!</strong> Восстановление системы из резервной копии приведет к потере всех данных, созданных после даты создания копии.
                        </div>
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="restoreBackupSelect" class="form-label">Выберите резервную копию для восстановления</label>
                                <select class="form-select" id="restoreBackupSelect">
                                    <option value="">Выберите резервную копию</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3 d-flex align-items-end">
                                <button class="btn btn-danger w-100" id="restoreBackupBtn" data-bs-toggle="modal" data-bs-target="#restoreModal">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>Восстановить систему
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection
