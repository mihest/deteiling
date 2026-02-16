@extends('layouts.app')

@section('title', 'Личный кабинет менеджера по контенту | Новости')

@section('content')
    @include('profile.content-manager._styles')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-content-manager')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('contentmanager.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Новости</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Новости</h1>
                    <a href="{{ route('logout') }}" class="btn btn-outline-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

                {{-- Заглушка из макета Менеджер по контенту_Личный кабинет/index.html --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-semibold">Управление новостями</h5>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addNewsModal">
                            <i class="bi bi-plus-circle me-2"></i>Добавить новость
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Заголовок</th>
                                        <th>Дата публикации</th>
                                        <th>Статус</th>
                                        <th>Просмотры</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-semibold">Новая услуга - Антигравийная пленка</td>
                                        <td>15.04.2024</td>
                                        <td><span class="badge bg-success status-badge">Опубликовано</span></td>
                                        <td>245</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editNewsModal" data-news-id="1">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold">Сезонная акция на химчистку</td>
                                        <td>10.04.2024</td>
                                        <td><span class="badge bg-success status-badge">Опубликовано</span></td>
                                        <td>187</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editNewsModal" data-news-id="2">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold">Обновление оборудования</td>
                                        <td>05.04.2024</td>
                                        <td><span class="badge bg-success status-badge">Опубликовано</span></td>
                                        <td>156</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editNewsModal" data-news-id="3">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold">Новые технологии в детейлинге</td>
                                        <td>01.04.2024</td>
                                        <td><span class="badge bg-secondary status-badge">Черновик</span></td>
                                        <td>0</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editNewsModal" data-news-id="4">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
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
