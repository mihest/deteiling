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
                        <li class="breadcrumb-item active" id="currentBreadcrumb">Мои отзывы</li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold" id="pageTitle">Мои отзывы</h1>
                    <div>
                        <button class="btn btn-outline-secondary" id="logoutBtn">
                            <i class="bi bi-box-arrow-right me-2"></i>Выйти
                        </button>
                    </div>
                </div>
                <!-- Вкладка Мои отзывы -->
                <div class="tab-pane fade show active" id="reviews-tab">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0 fw-semibold">Мои отзывы</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Дата</th>
                                        <th>Заказ</th>
                                        <th>Текст отзыва</th>
                                        <th>Оценка</th>
                                        <th>Статус</th>
                                        <th>Модератор</th>
                                        <th>Действия</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($feedbacks as $feedback)
                                        @php
                                            $createdDate = \Carbon\Carbon::parse($feedback->created_at)->format('d.m.Y');
                                            $orderLabel = $feedback->order
                                                ? '#' . $feedback->order->id . ' ' . ($feedback->order->service ?? '')
                                                : 'Заказ не найден';
                                            if ($feedback->date_public === null && $feedback->cause === null) {
                                                $statusText = 'На модерации';
                                                $statusClass = 'bg-info';
                                            } elseif ($feedback->cause !== null) {
                                                $statusText = 'Отклонено';
                                                $statusClass = 'bg-danger';
                                            } else {
                                                $statusText = 'Опубликовано';
                                                $statusClass = 'bg-success';
                                            }
                                            $moderatorName = $feedback->manager
                                                ? $feedback->manager->full_name()
                                                : ($feedback->moderatedByUser ? trim($feedback->moderatedByUser->full_name()) : null);
                                            $moderatorDate = $feedback->date_public
                                                ? \Carbon\Carbon::parse($feedback->date_public)->format('d.m.Y')
                                                : null;
                                            $shortText = \Illuminate\Support\Str::limit($feedback->text, 60, '...');
                                            $causeLabels = [
                                                'inappropriate_language' => 'Некорректные выражения',
                                                'false_information' => 'Недостоверная информация',
                                                'advertising' => 'Рекламный характер',
                                                'spam' => 'Спам',
                                                'other' => 'Другая причина',
                                            ];
                                        @endphp
                                        <tr>
                                            <td>{{ $createdDate }}</td>
                                            <td>{{ $orderLabel }}</td>
                                            <td class="review-text-preview">{{ $shortText }}</td>
                                            <td>{{ $feedback->rating ? $feedback->rating . ' / 10' : '—' }}</td>
                                            <td>
                                                <span class="badge status-badge {{ $statusClass }}">{{ $statusText }}</span>
                                            </td>
                                            <td>
                                                @if($moderatorName)
                                                    <small class="fw-medium">{{ $moderatorName }}</small><br>
                                                @endif
                                                @if($moderatorDate)
                                                    <small class="text-muted">{{ $moderatorDate }}</small><br>
                                                @endif
                                                @if($feedback->cause)
                                                    <small class="text-danger">Причина: {{ $causeLabels[$feedback->cause] ?? $feedback->cause }}</small>
                                                    @if($feedback->rejection_message)
                                                        <br><small class="text-muted">Примечание для вас: {{ $feedback->rejection_message }}</small>
                                                    @endif
                                                @endif
                                                @if(!$moderatorName && !$moderatorDate && !$feedback->cause)
                                                    —
                                                @endif
                                            </td>
                                            <td>
                                                <button
                                                    class="btn btn-sm btn-outline-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#fullReviewModal"
                                                    data-full-text="{{ e($feedback->text) }}"
                                                >
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">
                                                У вас пока нет отзывов
                                            </td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('profile.client._review_modal', ['orders' => $orders])
    <div class="modal fade" id="fullReviewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title fw-semibold">Полный текст отзыва</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body"><div id="fullReviewContent"></div></div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button></div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    @vite(['resources/js/profile/client-reviews.js'])
@endsection
