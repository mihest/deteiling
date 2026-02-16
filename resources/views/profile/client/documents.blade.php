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
                        <li class="breadcrumb-item active" id="currentBreadcrumb">Мои документы</li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold" id="pageTitle">Мои документы</h1>
                    <div>
                        <button class="btn btn-outline-secondary" id="logoutBtn">
                            <i class="bi bi-box-arrow-right me-2"></i>Выйти
                        </button>
                    </div>
                </div>
                <!-- Вкладка Мои документы -->
                <div class="tab-pane fade show active" id="documents-tab">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0 fw-semibold">Мои документы</h5>
                        </div>
                        <div class="card-body">
                            <h6 class="mb-3 fw-semibold">Группировка по обращениям</h6>

                            <!-- Документы по заказу #2456 -->
                            <div class="document-group">
                                <h6 class="text-primary mb-3 fw-semibold">
                                    <i class="bi bi-receipt me-2"></i>Заказ #2456 - Полировка кузова (15.04.2024)
                                </h6>
                                <div class="row">
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-item d-flex justify-content-between align-items-center">
                                            <span class="fw-medium">Договор оказания услуг</span>
                                            <button class="btn btn-sm btn-outline-primary" onclick="generateAndDownloadDocument('dogovor_2456.pdf', 'contract')">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-item d-flex justify-content-between align-items-center">
                                            <span class="fw-medium">Акт выполненных работ</span>
                                            <button class="btn btn-sm btn-outline-primary" onclick="generateAndDownloadDocument('akt_2456.pdf', 'act')">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-item d-flex justify-content-between align-items-center">
                                            <span class="fw-medium">Чек об оплате</span>
                                            <button class="btn btn-sm btn-outline-primary" onclick="downloadDocument('chek_2456.pdf')">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-item d-flex justify-content-between align-items-center">
                                            <span class="fw-medium">Гарантийный талон</span>
                                            <button class="btn btn-sm btn-outline-primary" onclick="downloadDocument('garantiya_2456.pdf')">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-item d-flex justify-content-between align-items-center">
                                            <span class="fw-medium">Фотоотчет</span>
                                            <button class="btn btn-sm btn-outline-primary" onclick="downloadDocument('fotootchet_2456.pdf')">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-item d-flex justify-content-between align-items-center">
                                            <span class="fw-medium">Видеоотчет</span>
                                            <button class="btn btn-sm btn-outline-primary" onclick="downloadDocument('video_2456.mp4')">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Документы по заказу #2448 -->
                            <div class="document-group">
                                <h6 class="text-primary mb-3 fw-semibold">
                                    <i class="bi bi-receipt me-2"></i>Заказ #2448 - Полировка кузова (10.03.2024)
                                </h6>
                                <div class="row">
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-item d-flex justify-content-between align-items-center">
                                            <span class="fw-medium">Договор оказания услуг</span>
                                            <button class="btn btn-sm btn-outline-primary" onclick="generateAndDownloadDocument('dogovor_2448.pdf', 'contract')">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-item d-flex justify-content-between align-items-center">
                                            <span class="fw-medium">Акт выполненных работ</span>
                                            <button class="btn btn-sm btn-outline-primary" onclick="generateAndDownloadDocument('akt_2448.pdf', 'act')">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-item d-flex justify-content-between align-items-center">
                                            <span class="fw-medium">Чек об оплате</span>
                                            <button class="btn btn-sm btn-outline-primary" onclick="downloadDocument('chek_2448.pdf')">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <div class="document-item d-flex justify-content-between align-items-center">
                                            <span class="fw-medium">Фотоотчет</span>
                                            <button class="btn btn-sm btn-outline-primary" onclick="downloadDocument('fotootchet_2448.pdf')">
                                                <i class="bi bi-download"></i>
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
@endsection

@section('js')
    @vite(['resources/js/profile/client-documents.js'])
@endsection
