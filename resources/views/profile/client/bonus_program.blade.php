@extends('layouts.app')

@section('title')
    Профиль
@endsection

@section('css')
    @vite(['resources/css/profile/client.css'])
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar')
            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb" id="breadcrumbNav">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#" data-tab="overview">Главная</a></li>
                        <li class="breadcrumb-item active" id="currentBreadcrumb">Программа лояльности</li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold" id="pageTitle">Программа лояльности</h1>
                    <div>
                        <button class="btn btn-outline-secondary" id="logoutBtn">
                            <i class="bi bi-box-arrow-right me-2"></i>Выйти
                        </button>
                    </div>
                </div>
                <!-- Вкладка Программа лояльности -->
                <div class="tab-pane fade show active" id="loyalty-tab">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0 fw-semibold">Программа лояльности</h5>
                        </div>
                        <div class="card-body">
                        <div class="text-center mb-4">
                            <h3 class="text-primary mb-2 fw-bold">Уровень: <span
                                    class="badge bg-primary level-badge" id="currentLevelName">{{ $currentLevel ? $currentLevel->name : 'Новичок' }}</span></h3>
                            <p class="text-muted">Ваша скидка: <span id="currentLevelSale">{{ $currentLevel ? $currentLevel->sale : 0 }}%</span> на все услуги</p>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-medium">Прогресс до следующего уровня:</span>
                                <span class="fw-medium" id="progressText">{{ $progressText }}</span>
                            </div>
                            <div class="progress loyalty-progress" id="loyaltyProgress">
                                <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%" id="progressBar"></div>
                                <!-- Маркеры уровней будут добавлены динамически -->
                            </div>
                            <div class="d-flex justify-content-between mt-2" id="levelMarkers">
                                <!-- Маркеры уровней будут добавлены через JavaScript -->
                            </div>
                        </div>

                            <h6 class="mb-3 fw-semibold">Преимущества уровней</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                    <tr>
                                        <th class="fw-semibold">Уровень</th>
                                        <th class="fw-semibold">Сумма расходов</th>
                                        <th class="fw-semibold">Скидка</th>
                                        <th class="fw-semibold">Привилегии</th>
                                    </tr>
                                    </thead>
                                    <tbody id="programsTableBody">
                                    @foreach($programs as $program)
                                        @php
                                            $isCurrent = $currentLevel && $program->id === $currentLevel->id;
                                        @endphp
                                        <tr @if($isCurrent) class="table-primary" @endif>
                                            <td>
                                                @if($isCurrent)
                                                    <strong>{{ $program->name }}</strong>
                                                @else
                                                    {{ $program->name }}
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $rangeText = $program->to_sum_expenses
                                                        ? number_format($program->from_sum_expenses, 0, '', ' ') . ' - ' . number_format($program->to_sum_expenses, 0, '', ' ') . ' руб.'
                                                        : number_format($program->from_sum_expenses, 0, '', ' ') . '+ руб.';
                                                @endphp
                                                @if($isCurrent)
                                                    <strong>{{ $rangeText }}</strong>
                                                @else
                                                    {{ $rangeText }}
                                                @endif
                                            </td>
                                            <td>
                                                @if($isCurrent)
                                                    <strong>{{ $program->sale }}%</strong>
                                                @else
                                                    {{ $program->sale }}%
                                                @endif
                                            </td>
                                            <td>
                                                @if($isCurrent)
                                                    <strong>{{ $program->basic_privileges }}</strong>
                                                @else
                                                    {{ $program->basic_privileges }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        window.loyaltyData = {
            programs: @json($programs),
            currentLevel: @json($currentLevel),
            nextLevel: @json($nextLevel),
            totalExpenses: {{ $totalExpenses }},
            progress: {{ $progress }},
            progressText: @json($progressText)
        };
    </script>
    @vite(['resources/js/profile/client-bonus-program.js'])
@endsection
