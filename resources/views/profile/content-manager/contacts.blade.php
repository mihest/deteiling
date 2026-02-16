@extends('layouts.app')

@section('title', 'Личный кабинет менеджера по контенту | Контакты')

@section('content')
    @include('profile.content-manager._styles')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-content-manager')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('contentmanager.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Контакты</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Контакты</h1>
                    <a href="{{ route('logout') }}" class="btn btn-outline-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

                {{-- Заглушка из макета Менеджер по контенту_Личный кабинет/index.html --}}
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0 fw-semibold">Контактная информация</h5>
                    </div>
                    <div class="card-body">
                        <form id="contactsForm">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contactPhone" class="form-label">Телефон</label>
                                        <input type="text" class="form-control" id="contactPhone" value="+7 (495) 123-45-67" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="contactEmail" value="info@detailing-pro.ru" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactAddress" class="form-label">Адрес</label>
                                        <textarea class="form-control" id="contactAddress" rows="3" required>г. Москва, ул. Примерная, д. 123</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contactWorkHours" class="form-label">Режим работы</label>
                                        <textarea class="form-control" id="contactWorkHours" rows="3" required>Пн-Пт: 9:00-20:00
Сб-Вс: 10:00-18:00</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactSocial" class="form-label">Социальные сети</label>
                                        <input type="text" class="form-control mb-2" id="contactVk" value="https://vk.com/detailingpro" placeholder="VK">
                                        <input type="text" class="form-control mb-2" id="contactInstagram" value="https://instagram.com/detailingpro" placeholder="Instagram">
                                        <input type="text" class="form-control" id="contactTelegram" value="https://t.me/detailingpro" placeholder="Telegram">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Карта</label>
                                <div class="contact-map">
                                    <div class="text-center">
                                        <i class="bi bi-map display-4 text-muted mb-3"></i>
                                        <p class="text-muted">Карта будет отображаться здесь</p>
                                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#mapSettingsModal">
                                            <i class="bi bi-geo-alt me-2"></i>Настроить карту
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success">Сохранить изменения</button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection

@push('modals')
    @include('profile.content-manager.modals')
@endpush
