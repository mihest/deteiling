@extends('layouts.app')

@section('title', 'Личный кабинет менеджера | Отчеты')

@section('content')
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --success: #27ae60;
            --accent: #e74c3c;
            --dark: #2c3e50;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--light-bg);
        }

        .sidebar {
            background: var(--primary);
            min-height: 100vh;
            transition: all 0.3s;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-left: 3px solid transparent;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left-color: var(--secondary);
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 12px;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .sidebar .nav-link-text {
            flex: 1;
            min-width: 0;
            word-wrap: break-word;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: var(--secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
            font-size: 1.1rem;
            overflow: hidden;
            position: relative;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-upload {
            position: absolute;
            bottom: 0;
            right: 0;
            background: rgba(0,0,0,0.5);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            cursor: pointer;
        }

        .stat-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            border-radius: 12px;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            background: rgba(52, 152, 219, 0.1);
            color: var(--secondary);
        }

        .card {
            border: none;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            border-radius: 12px;
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #e9ecef;
            padding: 1.25rem;
        }

        .card-title {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0;
        }

        .btn {
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 16px;
        }

        .btn-primary {
            background: var(--secondary);
            border-color: var(--secondary);
        }

        .btn-success {
            background: var(--success);
            border-color: var(--success);
        }

        .table th {
            font-weight: 600;
            color: var(--dark);
            border-bottom: 2px solid #dee2e6;
        }

        .status-badge {
            font-size: 0.75rem;
            padding: 6px 12px;
            font-weight: 500;
            min-width: 120px;
            text-align: center;
        }

        .order-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .order-card:hover {
            transform: translateY(-5px);
        }

        .calendar-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }

        .fc-toolbar {
            padding: 10px 0;
        }

        .fc-toolbar-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
        }

        .fc-button {
            background-color: var(--secondary) !important;
            border-color: var(--secondary) !important;
            font-weight: 500;
        }

        .fc-daygrid-event {
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 0.85rem;
        }

        .master-schedule {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .master-day {
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 1px 5px rgba(0,0,0,0.05);
        }

        .master-name {
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .time-slots {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .time-slot {
            padding: 6px 12px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            font-size: 0.85rem;
            background: #f8f9fa;
        }

        .time-slot.occupied {
            background: var(--secondary);
            color: white;
            border-color: var(--secondary);
        }

        .time-slot.absent {
            background: #e9ecef;
            color: #6c757d;
            border-color: #dee2e6;
            text-decoration: line-through;
        }

        .document-item {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 12px;
            border: 1px solid #e9ecef;
        }

        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .modal-header {
            border-bottom: 1px solid #e9ecef;
            padding: 1.25rem;
        }

        .modal-footer {
            border-top: 1px solid #e9ecef;
            padding: 1.25rem;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e9ecef;
            padding: 10px 15px;
        }

        .form-label {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .breadcrumb {
            background-color: transparent;
            padding: 0.75rem 0;
            margin-bottom: 1rem;
        }

        .breadcrumb-item a {
            color: var(--secondary);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: var(--dark);
        }

        .nav-tabs .nav-link {
            border: none;
            color: var(--dark);
            font-weight: 500;
            padding: 10px 20px;
        }

        .nav-tabs .nav-link.active {
            border-bottom: 2px solid var(--secondary);
            color: var(--secondary);
            background: transparent;
        }

        .report-filters {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .master-performance {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .master-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 15px;
        }

        .performance-bar {
            flex: 1;
            height: 10px;
            background: #e9ecef;
            border-radius: 5px;
            overflow: hidden;
        }

        .performance-fill {
            height: 100%;
            background: var(--success);
            border-radius: 5px;
        }

        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }

            .stat-card .card-icon {
                width: 50px;
                height: 50px;
                font-size: 1.3rem;
            }

            .sidebar .nav-link {
                padding: 10px 15px;
            }

            .time-slots {
                gap: 5px;
            }

            .time-slot {
                padding: 4px 8px;
                font-size: 0.8rem;
            }
        }
    </style>
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-manager')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('manager.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Отчеты</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Отчеты</h1>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-semibold">Отчеты по работе мастеров</h5>
                        <div>
                            <button class="btn btn-outline-success me-2" id="exportExcelBtn">
                                <i class="bi bi-file-earmark-excel me-1"></i>Excel
                            </button>
                            <button class="btn btn-outline-danger" id="exportPdfBtn">
                                <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="report-filters">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label for="reportMonth" class="form-label">Месяц</label>
                                    <select class="form-select" id="reportMonth">
                                        <option value="1">Январь</option>
                                        <option value="2">Февраль</option>
                                        <option value="3">Март</option>
                                        <option value="4" selected>Апрель</option>
                                        <option value="5">Май</option>
                                        <option value="6">Июнь</option>
                                        <option value="7">Июль</option>
                                        <option value="8">Август</option>
                                        <option value="9">Сентябрь</option>
                                        <option value="10">Октябрь</option>
                                        <option value="11">Ноябрь</option>
                                        <option value="12">Декабрь</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="reportYear" class="form-label">Год</label>
                                    <select class="form-select" id="reportYear">
                                        <option value="2023">2023</option>
                                        <option value="2024" selected>2024</option>
                                        <option value="2025">2025</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="reportMaster" class="form-label">Мастер</label>
                                    <select class="form-select" id="reportMaster">
                                        <option value="all">Все мастера</option>
                                        <option value="1">Петр Сергеев</option>
                                        <option value="2">Алексей Иванов</option>
                                        <option value="3">Дмитрий Петров</option>
                                        <option value="4">Михаил Сидоров</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3 d-flex align-items-end">
                                    <button class="btn btn-primary w-100" id="generateReportBtn">
                                        Сформировать отчет
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                <tr>
                                    <th>Мастер</th>
                                    <th>Выполнено заявок</th>
                                    <th>Общая выручка</th>
                                    <th>Средняя оценка</th>
                                    <th>Эффективность</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="fw-semibold">Петр Сергеев</td>
                                    <td>24</td>
                                    <td>215 000 ₽</td>
                                    <td>4.8</td>
                                    <td>
                                        <div class="master-performance">
                                            <div class="master-avatar">ПС</div>
                                            <div class="performance-bar">
                                                <div class="performance-fill" style="width: 92%"></div>
                                            </div>
                                            <span class="ms-2 fw-semibold">92%</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Алексей Иванов</td>
                                    <td>18</td>
                                    <td>167 000 ₽</td>
                                    <td>4.7</td>
                                    <td>
                                        <div class="master-performance">
                                            <div class="master-avatar">АИ</div>
                                            <div class="performance-bar">
                                                <div class="performance-fill" style="width: 85%"></div>
                                            </div>
                                            <span class="ms-2 fw-semibold">85%</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Дмитрий Петров</td>
                                    <td>12</td>
                                    <td>98 000 ₽</td>
                                    <td>4.6</td>
                                    <td>
                                        <div class="master-performance">
                                            <div class="master-avatar">ДП</div>
                                            <div class="performance-bar">
                                                <div class="performance-fill" style="width: 78%"></div>
                                            </div>
                                            <span class="ms-2 fw-semibold">78%</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Михаил Сидоров</td>
                                    <td>15</td>
                                    <td>132 500 ₽</td>
                                    <td>4.9</td>
                                    <td>
                                        <div class="master-performance">
                                            <div class="master-avatar">МС</div>
                                            <div class="performance-bar">
                                                <div class="performance-fill" style="width: 88%"></div>
                                            </div>
                                            <span class="ms-2 fw-semibold">88%</span>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-semibold mb-3">Статистика по услугам</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-light">
                                        <tr>
                                            <th>Услуга</th>
                                            <th>Количество</th>
                                            <th>Выручка</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>Керамическое покрытие</td>
                                            <td>18</td>
                                            <td>270 000 ₽</td>
                                        </tr>
                                        <tr>
                                            <td>Химчистка салона</td>
                                            <td>22</td>
                                            <td>176 000 ₽</td>
                                        </tr>
                                        <tr>
                                            <td>Полировка кузова</td>
                                            <td>15</td>
                                            <td>120 000 ₽</td>
                                        </tr>
                                        <tr>
                                            <td>Защита стекол</td>
                                            <td>10</td>
                                            <td>70 000 ₽</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-semibold mb-3">Общая статистика</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-light">
                                        <tr>
                                            <th>Показатель</th>
                                            <th>Значение</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>Всего заявок</td>
                                            <td>69</td>
                                        </tr>
                                        <tr>
                                            <td>Выполнено</td>
                                            <td>65</td>
                                        </tr>
                                        <tr>
                                            <td>Отклонено</td>
                                            <td>4</td>
                                        </tr>
                                        <tr>
                                            <td>Среднее время выполнения</td>
                                            <td>2.3 дня</td>
                                        </tr>
                                        <tr>
                                            <td>Общая выручка</td>
                                            <td>612 500 ₽</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection

@push('modals')
    @include('profile.manager.modals')
@endpush

