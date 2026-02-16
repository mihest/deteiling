@extends('layouts.app')

@section('title', 'Личный кабинет мастера | Настройки')
@vite(['resources/css/profile/client.css'])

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

        .upload-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .upload-item {
            position: relative;
            width: 120px;
            height: 120px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e9ecef;
        }

        .upload-item img, .upload-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .upload-item .remove-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(0,0,0,0.5);
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            cursor: pointer;
        }

        .comment-item {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 12px;
            border: 1px solid #e9ecef;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .comment-author {
            font-weight: 600;
            color: var(--dark);
        }

        .comment-date {
            color: #6c757d;
            font-size: 0.85rem;
        }

        .comment-text {
            margin-bottom: 0;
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

            .upload-item {
                width: 100px;
                height: 100px;
            }
        }
    </style>
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-master')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('master.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Настройки</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Настройки профиля мастера</h1>
                </div>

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
                                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#avatarModal">Изменить аватар</button>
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
                                                    <input type="email" class="form-control" id="userEmail" value="{{ auth()->user()->email }}">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="userPhone" class="form-label">Телефон</label>
                                                <input type="tel" class="form-control" id="userPhone" value="{{ auth()->user()->tel ?? '' }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="userSpecialization" class="form-label">Специализация</label>
                                                <input type="text" class="form-control" id="userSpecialization" value="Керамические покрытия, полировка">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Уведомления</label>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                                    <label class="form-check-label" for="emailNotifications">
                                                        Email-уведомления
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="smsNotifications">
                                                    <label class="form-check-label" for="smsNotifications">
                                                        SMS-уведомления
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="pushNotifications" checked>
                                                    <label class="form-check-label" for="pushNotifications">
                                                        Push-уведомления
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
    @include('profile.master.modals')
@endpush

