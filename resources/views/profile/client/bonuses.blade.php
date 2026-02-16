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
                        <li class="breadcrumb-item active" id="currentBreadcrumb">Бонусы и скидки</li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold" id="pageTitle">Бонусы и скидки</h1>
                    <div>
                        <button class="btn btn-outline-secondary" id="logoutBtn">
                            <i class="bi bi-box-arrow-right me-2"></i>Выйти
                        </button>
                    </div>
                </div>
                <!-- Вкладка Бонусы и скидки -->
                <div class="tab-pane fade show active" id="bonuses-tab">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0 fw-semibold">Бонусная система</h5>
                        </div>
                        <div class="card-body">
                            <div class="card bonus-card mb-4">
                                <div class="card-body">
                                    <h5 class="card-title fw-semibold">Текущий баланс</h5>
                                    <h2 class="display-6 fw-bold" id="bonusBalance">{{ number_format($balance, 0, '', ' ') }} баллов</h2>
                                    <p class="card-text">Доступно для списания: <span id="bonusBalanceText">{{ number_format($balance, 0, '', ' ') }}</span> баллов (<span id="bonusBalanceRub">{{ number_format($balance, 0, '', ' ') }}</span> руб.)</p>
                                </div>
                            </div>

                            <h6 class="mb-3 fw-semibold">История начисления бонусов</h6>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Дата</th>
                                        <th>Заказ</th>
                                        <th>Начислено</th>
                                        <th>Списано</th>
                                        <th>Баланс</th>
                                    </tr>
                                    </thead>
                                    <tbody id="bonusHistoryTable">
                                    <!-- Данные будут загружены через JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center mt-3">
                                <button class="btn btn-outline-primary" id="viewFullBonusHistoryBtn">
                                    <i class="bi bi-clock-history me-2"></i>Показать полную историю
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0 fw-semibold">Актуальные акции</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 border">
                                        <div class="card-body">
                                            <h6 class="card-title text-primary fw-semibold">Сезонная химчистка</h6>
                                            <p class="card-text">Специальное предложение на комплексную химчистку салона
                                                до 31 декабря 2025 года</p>
                                            <button class="btn btn-success btn-sm"
                                                    onclick="openOrderFromPromo('cleaning', 15, 'Сезонная химчистка')">
                                                Записаться
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 border">
                                        <div class="card-body">
                                            <h6 class="card-title text-primary fw-semibold">Приведи друга</h6>
                                            <p class="card-text">Получите 500 бонусных баллов за каждого приведенного
                                                друга</p>
                                            <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#referralModal">Пригласить друга
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="bonusHistoryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-semibold">Полная история начисления бонусов</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><label for="bonusPeriod" class="form-label">Период</label><select class="form-select" id="bonusPeriod"><option value="day">За день</option><option value="month">За месяц</option><option value="year">За год</option><option value="custom">Выбрать период</option></select></div>
                        <div class="col-md-4" id="customDateStartContainer" style="display: none;"><label for="customDateStart" class="form-label">Дата с</label><input type="date" class="form-control" id="customDateStart"></div>
                        <div class="col-md-4" id="customDateEndContainer" style="display: none;"><label for="customDateEnd" class="form-label">Дата по</label><input type="date" class="form-control" id="customDateEnd"></div>
                    </div>
                    <div class="table-responsive"><table class="table table-hover"><thead><tr><th>Дата</th><th>Заказ</th><th>Начислено</th><th>Списано</th><th>Баланс</th></tr></thead><tbody id="fullBonusHistoryTable"></tbody></table></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-success me-2" id="exportBonusExcelBtn"><i class="bi bi-file-earmark-excel me-1"></i>Excel</button>
                    <button class="btn btn-outline-danger me-2" id="exportBonusPdfBtn"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="referralModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-semibold">Пригласите друга</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <label for="referralLink" class="form-label">Ваша реферальная ссылка</label>
                    <div class="input-group"><input type="text" class="form-control" id="referralLink" value="https://detailing-pro.ru/ref/ivan123" readonly><button class="btn btn-outline-secondary" type="button" id="copyReferralLinkBtn"><i class="bi bi-clipboard"></i></button></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button></div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        window.bonusHistoriesData = @json($bonusHistories);
        window.bonusBalance = {{ $balance }};
    </script>
    @vite(['resources/js/profile/client-bonuses.js'])
@endsection
