@extends('layouts.app')

@section('title', 'Личный кабинет менеджера по контенту | Преимущества')

@section('content')
    @include('profile.content-manager._styles')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-content-manager')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('contentmanager.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Преимущества</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Преимущества</h1>
                    <a href="{{ route('logout') }}" class="btn btn-outline-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

                {{-- Заглушка из макета Менеджер по контенту_Личный кабинет/index.html --}}
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-semibold">Преимущества компании</h5>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAdvantageModal">
                            <i class="bi bi-plus-circle me-2"></i>Добавить преимущество
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="advantagesContainer">
                            <!-- Преимущества будут загружены динамически -->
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
