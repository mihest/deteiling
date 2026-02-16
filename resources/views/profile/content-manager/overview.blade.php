@extends('layouts.app')

@section('title', 'Личный кабинет менеджера по контенту | Обзор')

@section('content')
    @include('profile.content-manager._styles')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-content-manager')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('contentmanager.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Обзор</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Обзор</h1>
                    <a href="{{ route('logout') }}" class="btn btn-outline-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3"><i class="bi bi-newspaper"></i></div>
                                    <div>
                                        <h4 class="card-title mb-0 fw-bold">0</h4>
                                        <p class="card-text text-muted mb-0">Опубликовано новостей</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3"><i class="bi bi-images"></i></div>
                                    <div>
                                        <h4 class="card-title mb-0 fw-bold">0</h4>
                                        <p class="card-text text-muted mb-0">Работ в портфолио</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3"><i class="bi bi-chat-dots"></i></div>
                                    <div>
                                        <h4 class="card-title mb-0 fw-bold">{{ $moderationCount }}</h4>
                                        <p class="card-text text-muted mb-0">Отзывов на модерации</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3"><i class="bi bi-eye"></i></div>
                                    <div>
                                        <h4 class="card-title mb-0 fw-bold">—</h4>
                                        <p class="card-text text-muted mb-0">Посетителей сайта</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0 fw-semibold">Последние новости</h5>
                                <a href="{{ route('contentmanager.news') }}" class="text-primary">Все новости</a>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-0">Новостей пока нет.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0 fw-semibold">Новые отзывы на модерации</h5>
                                <a href="{{ route('contentmanager.reviews') }}" class="text-primary">Все отзывы</a>
                            </div>
                            <div class="card-body">
                                @forelse($moderationReviews as $f)
                                    @php
                                        $user = $f->order->auto->user ?? null;
                                        $author = $user ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) : 'Клиент';
                                        $orderNum = $f->order ? '#' . $f->order->id : '';
                                    @endphp
                                    <div class="review-item mb-3">
                                        <div class="review-header">
                                            <span class="review-author">{{ $author }}</span>
                                            <span class="review-date">{{ $f->created_at->format('d.m.Y H:i') }}</span>
                                        </div>
                                        <div class="review-rating">{{ $f->rating ? $f->rating . ' / 10' : '—' }}</div>
                                        <div class="review-text">{{ \Illuminate\Support\Str::limit($f->text, 80) }}</div>
                                        <small class="text-muted">Заказ {{ $orderNum }}</small>
                                        <div class="mt-2">
                                            <a href="{{ route('contentmanager.reviews') }}" class="btn btn-sm btn-outline-primary">К модерации</a>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">Отзывов на модерации нет.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection
