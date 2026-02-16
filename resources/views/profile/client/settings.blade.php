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
                        <li class="breadcrumb-item active" id="currentBreadcrumb">Настройки</li>
                    </ol>
                </nav>
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold" id="pageTitle">Настройки</h1>
                    <div>
                        <button class="btn btn-outline-secondary" id="logoutBtn">
                            <i class="bi bi-box-arrow-right me-2"></i>Выйти
                        </button>
                    </div>
                </div>
                <!-- Вкладка Настройки -->
                <div class="tab-pane fade show active" id="settings-tab">
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0 fw-semibold">Настройки личного кабинета</h5>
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
                                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#avatarModal">Изменить аватар</button>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <form id="settingsForm" method="POST" action="{{ route('profile.settings.profile') }}">
                                                @csrf
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="userName" class="form-label">ФИО</label>
                                                        <input type="text" class="form-control" id="userName" name="userName" value="{{ auth()->user()->full_name() }}">
                                                        @error('userName')
                                                            <div class="text-danger small">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="userEmail" class="form-label">Email</label>
                                                        <input type="email" class="form-control" id="userEmail" name="userEmail" value="{{ auth()->user()->email }}">
                                                        @error('userEmail')
                                                            <div class="text-danger small">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="userPhone" class="form-label">Телефон</label>
                                                    <input type="tel" class="form-control" id="userPhone" name="userPhone" value="{{ auth()->user()->tel }}">
                                                    @error('userPhone')
                                                        <div class="text-danger small">{{ $message }}</div>
                                                    @enderror
                                                </div>
{{--                                                <div class="mb-3">--}}
{{--                                                    <label class="form-label">Уведомления</label>--}}
{{--                                                    <div class="form-check">--}}
{{--                                                        <input class="form-check-input" type="checkbox" id="emailNotifications" checked>--}}
{{--                                                        <label class="form-check-label" for="emailNotifications">--}}
{{--                                                            Email-уведомления--}}
{{--                                                        </label>--}}
{{--                                                    </div>--}}
{{--                                                    <div class="form-check">--}}
{{--                                                        <input class="form-check-input" type="checkbox" id="smsNotifications" checked>--}}
{{--                                                        <label class="form-check-label" for="smsNotifications">--}}
{{--                                                            SMS-уведомления--}}
{{--                                                        </label>--}}
{{--                                                    </div>--}}
{{--                                                    <div class="form-check">--}}
{{--                                                        <input class="form-check-input" type="checkbox" id="pushNotifications">--}}
{{--                                                        <label class="form-check-label" for="pushNotifications">--}}
{{--                                                            Push-уведомления--}}
{{--                                                        </label>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
                                                <div class="mb-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="privacyPolicy" name="privacyPolicy" checked required>
                                                        <label class="form-check-label" for="privacyPolicy">
                                                            Я согласен на обработку персональных данных
                                                        </label>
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
                                    <form id="passwordForm" method="POST" action="{{ route('profile.settings.password') }}">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="currentPassword" class="form-label">Текущий пароль</label>
                                            <input type="password" class="form-control" id="currentPassword" name="current_password">
                                            @error('current_password')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="newPassword" class="form-label">Новый пароль</label>
                                            <input type="password" class="form-control" id="newPassword" name="new_password">
                                            @error('new_password')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="confirmPassword" class="form-label">Подтверждение пароля</label>
                                            <input type="password" class="form-control" id="confirmPassword" name="new_password_confirmation">
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="btn btn-success">Сменить пароль</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    @vite(['resources/js/profile/client-settings.js'])
@endsection
