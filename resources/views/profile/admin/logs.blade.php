@extends('layouts.app')

@section('title', 'Панель администратора | Логи системы')

@section('content')
    @include('profile.admin._styles')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-admin')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Логи системы</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Логи системы</h1>
                    <a href="{{ route('logout') }}" class="btn btn-outline-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

                {{-- Из макета Системный администратор_Личный кабинет/index_3.html --}}
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0 fw-semibold">Журнал событий системы</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-3 mb-2">
                                <label for="logTypeFilter" class="form-label">Тип события</label>
                                <select class="form-select" id="logTypeFilter">
                                    <option value="all">Все события</option>
                                    <option value="info">Информация</option>
                                    <option value="warning">Предупреждения</option>
                                    <option value="error">Ошибки</option>
                                    <option value="security">Безопасность</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label for="logUserFilter" class="form-label">Пользователь</label>
                                <select class="form-select" id="logUserFilter">
                                    <option value="all">Все пользователи</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label for="logDateFrom" class="form-label">Дата с</label>
                                <input type="date" class="form-control" id="logDateFrom">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label for="logDateTo" class="form-label">Дата по</label>
                                <input type="date" class="form-control" id="logDateTo">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <button class="btn btn-outline-primary me-2" id="applyLogFiltersBtn">
                                    <i class="bi bi-filter me-2"></i>Применить фильтры
                                </button>
                                <button class="btn btn-outline-secondary" id="clearLogFiltersBtn">
                                    <i class="bi bi-x-circle me-2"></i>Очистить
                                </button>
                            </div>
                            <div>
                                <button class="btn btn-outline-success me-2" id="exportLogsExcelBtn">
                                    <i class="bi bi-file-earmark-excel me-1"></i>Excel
                                </button>
                                <button class="btn btn-outline-danger" id="exportLogsPdfBtn">
                                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Время</th>
                                        <th>Тип</th>
                                        <th>Пользователь</th>
                                        <th>Действие</th>
                                        <th>Результат</th>
                                        <th>IP-адрес</th>
                                    </tr>
                                </thead>
                                <tbody id="systemLogsTable">
                                    <!-- Логи системы будут загружены динамически -->
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted" id="logCountText">Показано 50 из 1,247 записей</div>
                            <nav>
                                <ul class="pagination mb-0">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">Предыдущая</a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Следующая</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection
