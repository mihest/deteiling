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
                        <li class="breadcrumb-item active" id="currentBreadcrumb">Мои автомобили</li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold" id="pageTitle">Мои автомобили</h1>
                    <div>
                        <button class="btn btn-outline-secondary" id="logoutBtn">
                            <i class="bi bi-box-arrow-right me-2"></i>Выйти
                        </button>
                    </div>
                </div>
                <!-- Вкладка Мои автомобили -->
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="vehicles-tab">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0 fw-semibold">Мои автомобили</h5>
                            <button type="button" class="btn btn-success" id="addVehicleBtn" data-bs-toggle="modal"
                                    data-bs-target="#vehicleModal">
                                <i class="bi bi-plus-circle me-2"></i>Добавить автомобиль
                            </button>
                        </div>

                        <div id="vehiclesContainer">
                            <!-- Автомобили будут загружены через JavaScript -->
                        </div>

                        <div id="noVehiclesMessage" class="text-center py-5" style="display: none;">
                            <i class="bi bi-car-front display-1 text-muted"></i>
                            <h5 class="mt-3 text-muted">У вас пока нет добавленных автомобилей</h5>
                            <p class="text-muted">Добавьте первый автомобиль, чтобы начать историю обслуживания</p>
                            <button type="button" class="btn btn-success mt-2" id="addFirstVehicleBtn" data-bs-toggle="modal"
                                    data-bs-target="#vehicleModal">
                                <i class="bi bi-plus-circle me-2"></i>Добавить автомобиль
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    <div class="modal fade" id="vehicleModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-semibold" id="modalTitle">Добавить автомобиль</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button></div>
                <div class="modal-body">
                    <form id="vehicleForm">
                        <input type="hidden" id="vehicleId">
                        <div class="mb-3"><label for="brand" class="form-label">Марка</label><input type="text" class="form-control" id="brand" required></div>
                        <div class="mb-3"><label for="model" class="form-label">Модель</label><input type="text" class="form-control" id="model" required></div>
                        <div class="mb-3"><label for="year" class="form-label">Год выпуска</label><input type="number" class="form-control" id="year" min="1990" max="2024" required></div>
                        <div class="mb-3"><label for="color" class="form-label">Цвет</label><input type="text" class="form-control" id="color" required></div>
                        <div class="mb-3"><label for="vin" class="form-label">VIN-код</label><input type="text" class="form-control" id="vin"></div>
                        <div class="mb-3"><label for="licensePlate" class="form-label">Госномер</label><input type="text" class="form-control" id="licensePlate"></div>
                        <div class="mb-3"><div class="form-check"><input class="form-check-input" type="checkbox" id="vehiclePrivacyPolicy" required><label class="form-check-label" for="vehiclePrivacyPolicy">Я согласен на обработку персональных данных</label></div></div>
                    </form>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button><button type="button" class="btn btn-success" id="saveVehicleBtn">Сохранить</button></div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="serviceHistoryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-semibold" id="serviceHistoryTitle">История обслуживания</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body"><div class="service-history" id="serviceHistoryContent"></div></div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button></div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="deleteVehicleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-semibold">Подтверждение удаления</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body"><p>Вы уверены, что хотите удалить автомобиль? Вся история обслуживания будет удалена.</p></div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button><button type="button" class="btn btn-danger" id="confirmDeleteVehicleBtn">Удалить</button></div>
            </div>
        </div>
    </div>
@endpush

@section('js')
    <script>
        window.vehiclesData = @json($autos);
    </script>
    @vite(['resources/js/profile/client-cars.js'])
@endsection
