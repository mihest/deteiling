@extends('layouts.app')

@section('title', 'Личный кабинет менеджера по контенту | Настройки')

@section('content')
    @include('profile.content-manager._styles')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-content-manager')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('contentmanager.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Настройки</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Настройки</h1>
                    <a href="{{ route('logout') }}" class="btn btn-outline-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

                {{-- Заглушка из макета Менеджер по контенту_Личный кабинет/index.html --}}
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0 fw-semibold">Настройки профиля</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-4">
                                        <div class="avatar-preview">
                                            <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : '' }}" alt="Аватар" id="settingsAvatarImg">
                                            <div class="avatar-edit" data-bs-toggle="modal" data-bs-target="#avatarModal">
                                                <i class="bi bi-camera"></i>
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#avatarModal">Изменить аватар</button>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <form id="settingsForm">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label for="userName" class="form-label">ФИО</label>
                                                    <input type="text" class="form-control" id="userName" value="{{ auth()->user()->full_name() }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="userEmail" class="form-label">Email</label>
                                                    <input type="email" class="form-control" id="userEmail" value="{{ auth()->user()->email ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="userPhone" class="form-label">Телефон</label>
                                                <input type="tel" class="form-control" id="userPhone" value="{{ auth()->user()->tel ?? '' }}">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Уведомления</label>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                                    <label class="form-check-label" for="emailNotifications">Email-уведомления</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="smsNotifications">
                                                    <label class="form-check-label" for="smsNotifications">SMS-уведомления</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="pushNotifications" checked>
                                                    <label class="form-check-label" for="pushNotifications">Push-уведомления</label>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-end">
                                                <button type="button" class="btn btn-secondary me-2">Отмена</button>
                                                <button type="submit" class="btn btn-success">Сохранить изменения</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0 fw-semibold">Смена пароля</h5>
                            </div>
                            <div class="card-body">
                                <form id="passwordForm">
                                    <div class="mb-3">
                                        <label for="currentPassword" class="form-label">Текущий пароль</label>
                                        <input type="password" class="form-control" id="currentPassword">
                                    </div>
                                    <div class="mb-3">
                                        <label for="newPassword" class="form-label">Новый пароль</label>
                                        <input type="password" class="form-control" id="newPassword">
                                    </div>
                                    <div class="mb-3">
                                        <label for="confirmPassword" class="form-label">Подтверждение пароля</label>
                                        <input type="password" class="form-control" id="confirmPassword">
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-success">Сменить пароль</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection

@push('modals')
    @include('profile.content-manager.modals')
@endpush
