<div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <!-- Хлебные крошки -->
    <nav aria-label="breadcrumb" id="breadcrumbNav">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" data-tab="overview">Главная</a></li>
            <li class="breadcrumb-item active" id="currentBreadcrumb">Обзор</li>
        </ol>
    </nav>

    <!-- Заголовок и кнопки -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold" id="pageTitle">Обзор</h1>
        <div>
            <button class="btn btn-success me-2" id="newOrderBtn" data-bs-toggle="modal"
                    data-bs-target="#newOrderModal">
                <i class="bi bi-plus-circle me-2"></i>Новая запись
            </button>
            <button class="btn btn-outline-secondary" id="logoutBtn">
                <i class="bi bi-box-arrow-right me-2"></i>Выйти
            </button>
        </div>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="overview-tab">
            <!-- Карточки статистики -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="card-icon me-3">
                                    <i class="bi bi-car-front"></i>
                                </div>
                                <div>
                                    <h4 class="card-title mb-0 fw-bold">{{ sizeof(auth()->user()->autos) }}</h4>
                                    <p class="card-text text-muted mb-0">Мои автомобили</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="card-icon me-3">
                                    <i class="bi bi-clipboard-check"></i>
                                </div>
                                <div>
                                    <h4 class="card-title mb-0 fw-bold">{{ sizeof($active_orders) + sizeof($orders) }}</h4>
                                    <p class="card-text text-muted mb-0">Всего заказов</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="card-icon me-3">
                                    <i class="bi bi-gift"></i>
                                </div>
                                <div>
                                    <h4 class="card-title mb-0 fw-bold">{{ auth()->user()->balance_bon }}</h4>
                                    <p class="card-text text-muted mb-0">Накоплено бонусов</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="card-icon me-3">
                                    <i class="bi bi-award"></i>
                                </div>
                                <div>
                                    <h4 class="card-title mb-0 fw-bold">{{ auth()->user()->bonus_program->name }}</h4>
                                    <p class="card-text text-muted mb-0">Уровень лояльности</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Бонусная карта -->
            <div class="card bonus-card mb-4">
                <div class="card-body">
                    <h5 class="card-title fw-semibold">Ваш бонусный счет</h5>
                    <h2 class="display-6 fw-bold">{{ number_format(auth()->user()->balance_bon, 0, ',', ' ') }}
                        баллов</h2>
                    <p class="card-text mb-0">1 балл = 1 рубль при оплате услуг</p>
                </div>
            </div>

            <!-- Активные заказы -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-semibold">Активные заказы</h5>
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                            data-bs-target="#archiveOrdersModal">Архивные заказы
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>№ Заказа</th>
                                <th>Услуга</th>
                                <th>Автомобиль</th>
                                <th>Дата</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $serviceLabels = [
                                    'ceramic'   => 'Керамическое покрытие',
                                    'polishing' => 'Полировка кузова',
                                    'cleaning'  => 'Химчистка салона',
                                    'protection'=> 'Защита стекол',
                                    'complex'   => 'Комплекс "Все включено"',
                                ];
                            @endphp
                            @foreach($active_orders as $order)
                                @php
                                    $vehicleName   = $order->auto->model->brand->name . ' ' . $order->auto->model->name;
                                    $orderDate     = \Carbon\Carbon::parse($order->date_of_visit)->format('d.m.Y');
                                    $totalFormatted= number_format($order->total_cost ?? 0, 0, '', ' ') . ' ₽';
                                    $serviceLabel  = $serviceLabels[$order->service] ?? $order->service;
                                @endphp
                                <tr>
                                    <td class="fw-semibold">#{{ $order->id }}</td>
                                    <td>{{ $serviceLabel }}</td>
                                    <td>{{ $vehicleName }}</td>
                                    <td>{{ $orderDate }} - {{ \Carbon\Carbon::parse($order->time_of_visit)->format('H:i') }}</td>
                                    <td>
                                        <span class="badge {{
                                                            $order->customer_status == 'В работе' ? 'bg-success' :
                                                            ($order->customer_status == 'Ожидает' ? 'bg-info' :
                                                            ($order->customer_status == 'Отменен' ? 'bg-danger' : 'bg-secondary'))
                                                        }} status-badge">{{ $order->customer_status }}</span>
                                    </td>
                                    <td>
                                        <button
                                            class="btn btn-sm btn-outline-primary me-1 view-order-details"
                                            data-order-id="{{ $order->id }}"
                                            data-order-status="{{ $order->customer_status }}"
                                            data-order-service="{{ $serviceLabel }}"
                                            data-order-vehicle="{{ $vehicleName }}"
                                            data-order-date="{{ $orderDate }}"
                                            data-order-total="{{ $totalFormatted }}"
                                            data-order-discount="0 ₽"
                                            data-order-final="{{ $totalFormatted }}"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-telephone"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Персональные рекомендации -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0 fw-semibold">Персональные рекомендации</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">На основе истории ваших заказов мы подобрали для вас специальные
                        предложения:</p>
                    <ul class="mb-3">
                        <li>Обновление полировки для BMW X5 - скидка 10%</li>
                        <li>Сезонная химчистка для Audi A4 - специальная цена</li>
                        <li>Комплекс "Все включено" - экономия 15%</li>
                    </ul>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#newOrderModal">Записаться на
                        рекомендованную услугу
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="archiveOrdersModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Архивные заказы</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @php
                    $serviceLabels = [
                        'ceramic'   => 'Керамическое покрытие',
                        'polishing' => 'Полировка кузова',
                        'cleaning'  => 'Химчистка салона',
                        'protection'=> 'Защита стекол',
                        'complex'   => 'Комплекс "Все включено"',
                    ];
                    $archiveServices = $orders->pluck('service')->filter()->unique()->values();
                    $archiveStatuses = $orders->pluck('customer_status')->filter()->unique()->values();
                @endphp
                    <!-- Фильтры -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label for="dateFrom" class="form-label">Дата с</label>
                        <input type="date" class="form-control" id="dateFrom">
                    </div>
                    <div class="col-md-3">
                        <label for="dateTo" class="form-label">Дата по</label>
                        <input type="date" class="form-control" id="dateTo">
                    </div>
                    <div class="col-md-3">
                        <label for="serviceFilter" class="form-label">Услуга</label>
                        <select class="form-select" id="serviceFilter">
                            <option value="">Все услуги</option>
                            @foreach($archiveServices as $svc)
                                @php $label = $serviceLabels[$svc] ?? $svc; @endphp
                                <option value="{{ $svc }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="statusFilter" class="form-label">Статус</label>
                        <select class="form-select" id="statusFilter">
                            <option value="">Все статусы</option>
                            @foreach($archiveStatuses as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>№ Заказа</th>
                            <th>Услуга</th>
                            <th>Автомобиль</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                        </thead>
                        <tbody id="archiveOrdersTbody">
                        @foreach($orders as $order)
                            @php
                                $vehicleName = $order->auto->model->brand->name . ' ' . $order->auto->model->name;
                                $orderDate = \Carbon\Carbon::parse($order->date_of_visit)->format('d.m.Y');
                                $orderDateIso = \Carbon\Carbon::parse($order->date_of_visit)->format('Y-m-d');
                                $totalFormatted = number_format($order->total_cost ?? 0, 0, '', ' ') . ' ₽';
                            @endphp
                            @php $serviceLabel = $serviceLabels[$order->service] ?? $order->service; @endphp
                            <tr
                                data-date="{{ $orderDateIso }}"
                                data-service="{{ e($order->service ?? '') }}"
                                data-status="{{ e($order->customer_status ?? '') }}"
                            >
                                <td class="fw-semibold">#{{ $order->id }}</td>
                                <td>{{ $serviceLabel }}</td>
                                <td>{{ $vehicleName }}</td>
                                <td>{{ $orderDate }}</td>
                                <td>
                                    <span class="badge {{
                                                            $order->customer_status == 'В работе' ? 'bg-success' :
                                                            ($order->customer_status == 'Ожидает' ? 'bg-info' :
                                                            ($order->customer_status == 'Отменен' ? 'bg-danger' : 'bg-secondary'))
                                                        }} status-badge">{{ $order->customer_status }}</span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary me-1 view-order-details"
                                            data-order-id="{{ $order->id }}"
                                            data-order-status="{{ $order->customer_status }}"
                                            data-order-service="{{ $serviceLabel }}"
                                            data-order-vehicle="{{ $vehicleName }}"
                                            data-order-date="{{ $orderDate }}"
                                            data-order-total="{{ $totalFormatted }}"
                                            data-order-discount="0 ₽"
                                            data-order-final="{{ $totalFormatted }}"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @if(in_array($order->customer_status, ['Завершен', 'Завершена']) && $order->feedbacks->whereNull('cause')->isEmpty())
                                    <button class="btn btn-sm btn-outline-success"
                                            onclick="openReviewModal('{{ $order->id }}')">
                                        <i class="bi bi-chat-dots"></i>
                                    </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Детали заказа</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <h6 class="fw-semibold">Информация о заказе</h6>
                    <p><strong>Номер заказа:</strong> <span id="orderDetailsNumber"></span></p>
                    <p><strong>Услуга:</strong> <span id="orderDetailsService"></span></p>
                    <p><strong>Автомобиль:</strong> <span id="orderDetailsVehicle"></span></p>
                    <p><strong>Дата:</strong> <span id="orderDetailsDate"></span></p>
                    <p><strong>Статус:</strong> <span id="orderDetailsStatus"></span></p>
                </div>
                <div class="mb-3">
                    <h6 class="fw-semibold">Стоимость</h6>
                    <p><strong>Общая стоимость:</strong> <span id="orderDetailsTotalCost"></span></p>
                    <p><strong>Скидка:</strong> <span id="orderDetailsDiscount"></span></p>
                    <p><strong>Итого к оплате:</strong> <span id="orderDetailsFinalCost"></span></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="vehicleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-semibold" id="modalTitle">Добавить автомобиль</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="vehicleForm">
                    <input type="hidden" id="vehicleId">
                    <div class="mb-3"><label for="brand" class="form-label">Марка</label><input type="text"
                                                                                                class="form-control"
                                                                                                id="brand" required>
                    </div>
                    <div class="mb-3"><label for="model" class="form-label">Модель</label><input type="text"
                                                                                                 class="form-control"
                                                                                                 id="model" required>
                    </div>
                    <div class="mb-3"><label for="year" class="form-label">Год выпуска</label><input type="number"
                                                                                                     class="form-control"
                                                                                                     id="year"
                                                                                                     min="1990"
                                                                                                     max="2024"
                                                                                                     required></div>
                    <div class="mb-3"><label for="color" class="form-label">Цвет</label><input type="text"
                                                                                               class="form-control"
                                                                                               id="color" required>
                    </div>
                    <div class="mb-3"><label for="vin" class="form-label">VIN-код</label><input type="text"
                                                                                                class="form-control"
                                                                                                id="vin"></div>
                    <div class="mb-3"><label for="licensePlate" class="form-label">Госномер</label><input type="text"
                                                                                                          class="form-control"
                                                                                                          id="licensePlate">
                    </div>
                    <div class="mb-3">
                        <div class="form-check"><input class="form-check-input" type="checkbox"
                                                       id="vehiclePrivacyPolicy" required><label
                                class="form-check-label" for="vehiclePrivacyPolicy">Я согласен на обработку персональных
                                данных</label></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveVehicleBtn">Сохранить</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="newOrderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="newOrderModalTitle">Новая запись на услугу</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="newOrderForm">
                    <div class="mb-3">
                        <label for="selectedVehicle" class="form-label">Выберите автомобиль</label>
                        <select class="form-select" id="selectedVehicle" required>
                            <option value="">Выберите автомобиль</option>
                            @foreach(auth()->user()->autos as $car)
                                <option value="{{ $car->id }}">
                                    {{ $car->color->name . ' ' . $car->model->brand->name . ' ' . $car->model->name . ' (' . $car->year_release . ')' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">
                            <a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#vehicleModal">Добавить новый автомобиль</a>
                        </div>
                    </div>
                    <div class="mb-3" id="serviceTypeContainer"><label for="serviceType" class="form-label">Тип
                            услуги</label><select class="form-select" id="serviceType" required>
                            <option value="">Выберите услугу</option>
                            <option value="ceramic">Керамическое покрытие</option>
                            <option value="polishing">Полировка кузова</option>
                            <option value="cleaning">Химчистка салона</option>
                            <option value="protection">Защита стекол</option>
                            <option value="complex">Комплекс "Все включено"</option>
                        </select></div>
                    <div id="promoServiceName" class="mb-3" style="display: none;"><label class="form-label">Услуга по
                            акции</label>
                        <div class="alert alert-info"><strong id="promoServiceNameText"></strong></div>
                    </div>
                    <div class="mb-3"><label for="urgency" class="form-label">Срочность</label><select
                            class="form-select" id="urgency" required>
                            <option value="standard">Стандартная (3-5 дней)</option>
                            <option value="express">Экспресс (1-2 дня)</option>
                            <option value="urgent">Срочная (в течение дня)</option>
                        </select></div>
                    <div class="mb-3"><label for="orderDate" class="form-label">Дата записи</label><input type="date"
                                                                                                          class="form-control"
                                                                                                          id="orderDate"
                                                                                                          required>
                    </div>
                    <div class="mb-3"><label class="form-label">Выберите время</label>
                        <div class="time-slots" id="timeSlots"></div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check"><input class="form-check-input" type="checkbox" id="orderPrivacyPolicy"
                                                       required><label class="form-check-label"
                                                                       for="orderPrivacyPolicy">Я согласен на обработку
                                персональных данных</label></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveOrderBtn">Записаться</button>
            </div>
        </div>
    </div>
</div>
@include('profile.client._review_modal', ['orders' => $ordersForReview ?? []])
<div class="modal fade" id="editOrderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-semibold">Редактирование заказа</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editOrderForm">
                    <div class="mb-3"><label for="editOrderDate" class="form-label">Дата записи</label><input
                            type="date" class="form-control" id="editOrderDate" required></div>
                    <div class="mb-3"><label class="form-label">Выберите время</label>
                        <div class="time-slots" id="editTimeSlots"></div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check"><input class="form-check-input" type="checkbox"
                                                       id="editOrderPrivacyPolicy" required><label
                                class="form-check-label" for="editOrderPrivacyPolicy">Я согласен на обработку
                                персональных данных</label></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveEditOrderBtn">Сохранить изменения</button>
            </div>
        </div>
    </div>
</div>
