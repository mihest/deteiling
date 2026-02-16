@extends('layouts.app')

@section('title', 'Панель администратора | Обзор системы')

@section('content')
    @include('profile.admin._styles')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-admin')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Обзор системы</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Обзор системы</h1>
                    <div>
                        <button class="btn btn-outline-secondary me-2" id="refreshBtn">
                            <i class="bi bi-arrow-clockwise me-2"></i>Обновить
                        </button>
                        <a href="{{ route('logout') }}" class="btn btn-outline-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i>Выйти
                        </a>
                    </div>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

                {{-- Из макета Системный администратор_Личный кабинет/index_3.html --}}
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card users h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3"><i class="bi bi-people"></i></div>
                                    <div>
                                        <h4 class="card-title mb-0 fw-bold" id="totalEmployees">{{ $employeesCount }}</h4>
                                        <p class="card-text text-muted mb-0">Сотрудников в системе</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card backup h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3"><i class="bi bi-database-check"></i></div>
                                    <div>
                                        <h4 class="card-title mb-0 fw-bold" id="backupCount">24</h4>
                                        <p class="card-text text-muted mb-0">Резервных копий</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card logs h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3"><i class="bi bi-journal"></i></div>
                                    <div>
                                        <h4 class="card-title mb-0 fw-bold" id="logCount">1,247</h4>
                                        <p class="card-text text-muted mb-0">Записей в логах</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card system h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3"><i class="bi bi-heart-pulse"></i></div>
                                    <div>
                                        <h4 class="card-title mb-0 fw-bold" id="systemStatus">100%</h4>
                                        <p class="card-text text-muted mb-0">Статус системы</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-semibold">Последние действия в системе</h5>
                        <a href="#" class="text-primary" id="showAllActivitiesBtn" data-bs-toggle="modal" data-bs-target="#activitiesModal">Показать все</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Время</th>
                                        <th>Пользователь</th>
                                        <th>Действие</th>
                                        <th>Результат</th>
                                        <th>IP-адрес</th>
                                    </tr>
                                </thead>
                                <tbody id="recentActivitiesTable">
                                    <!-- Последние действия будут загружены динамически -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection
