@extends('layouts.app')

@section('title', 'Личный кабинет менеджера по контенту | Модерация отзывов')

@section('content')
    @include('profile.content-manager._styles')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-content-manager')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('contentmanager.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Модерация отзывов</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Модерация отзывов</h1>
                    <a href="{{ route('logout') }}" class="btn btn-outline-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0 fw-semibold">Модерация отзывов</h5>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-tabs" id="reviewsTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="moderation-reviews-tab" data-bs-toggle="tab" data-bs-target="#moderation-reviews" type="button" role="tab">На модерации</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="published-reviews-tab" data-bs-toggle="tab" data-bs-target="#published-reviews" type="button" role="tab">Опубликованные</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="rejected-reviews-tab" data-bs-toggle="tab" data-bs-target="#rejected-reviews" type="button" role="tab">Отклоненные</button>
                            </li>
                        </ul>
                        <div class="tab-content mt-3">
                            <div class="tab-pane fade show active" id="moderation-reviews" role="tabpanel">
                                <div id="moderationReviewsContainer">
                                    @forelse($moderation as $f)
                                        @php
                                            $user = $f->order->auto->user ?? null;
                                            $author = $user ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) : 'Клиент';
                                            $orderNum = $f->order ? '#' . $f->order->id : '';
                                        @endphp
                                        <div class="review-item" data-feedback-id="{{ $f->id }}">
                                            <div class="review-header">
                                                <span class="review-author">{{ $author }}</span>
                                                <span class="review-date">{{ $f->created_at->format('d.m.Y H:i') }}</span>
                                            </div>
                                            <div class="review-rating">{{ $f->rating ? $f->rating . ' / 10' : '—' }}</div>
                                            <div class="review-text">{{ $f->text }}</div>
                                            <small class="text-muted">Заказ {{ $orderNum }}</small>
                                            <div class="d-flex gap-2 mt-2">
                                                <button type="button" class="btn btn-sm btn-success btn-approve-review" data-feedback-id="{{ $f->id }}">Опубликовать</button>
                                                <button type="button" class="btn btn-sm btn-danger btn-reject-review" data-feedback-id="{{ $f->id }}">Отклонить</button>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-muted">Отзывов на модерации нет</p>
                                    @endforelse
                                </div>
                            </div>
                            <div class="tab-pane fade" id="published-reviews" role="tabpanel">
                                <div id="publishedReviewsContainer">
                                    @forelse($published as $f)
                                        @php
                                            $user = $f->order->auto->user ?? null;
                                            $author = $user ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) : 'Клиент';
                                            $orderNum = $f->order ? '#' . $f->order->id : '';
                                        @endphp
                                        <div class="review-item" data-feedback-id="{{ $f->id }}">
                                            <div class="review-header">
                                                <span class="review-author">{{ $author }}</span>
                                                <span class="review-date">{{ $f->created_at->format('d.m.Y H:i') }} · Опубликовано {{ $f->date_public ? \Carbon\Carbon::parse($f->date_public)->format('d.m.Y') : '' }}</span>
                                            </div>
                                            <div class="review-rating">{{ $f->rating ? $f->rating . ' / 10' : '—' }}</div>
                                            <div class="review-text">{{ $f->text }}</div>
                                            <small class="text-muted">Заказ {{ $orderNum }}</small>
                                        </div>
                                    @empty
                                        <p class="text-muted">Опубликованных отзывов нет</p>
                                    @endforelse
                                </div>
                            </div>
                            <div class="tab-pane fade" id="rejected-reviews" role="tabpanel">
                                <div id="rejectedReviewsContainer">
                                    @forelse($rejected as $f)
                                        @php
                                            $user = $f->order->auto->user ?? null;
                                            $author = $user ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) : 'Клиент';
                                            $orderNum = $f->order ? '#' . $f->order->id : '';
                                        @endphp
                                        <div class="review-item" data-feedback-id="{{ $f->id }}">
                                            <div class="review-header">
                                                <span class="review-author">{{ $author }}</span>
                                                <span class="review-date">{{ $f->created_at->format('d.m.Y H:i') }}</span>
                                            </div>
                                            <div class="review-rating">{{ $f->rating ? $f->rating . ' / 10' : '—' }}</div>
                                            <div class="review-text">{{ $f->text }}</div>
                                            <small class="text-muted">Заказ {{ $orderNum }}</small>
                                            @if($f->cause)
                                                @php
                                                    $causeLabels = [
                                                        'inappropriate_language' => 'Некорректные выражения',
                                                        'false_information' => 'Недостоверная информация',
                                                        'advertising' => 'Рекламный характер',
                                                        'spam' => 'Спам',
                                                        'other' => 'Другая причина',
                                                    ];
                                                @endphp
                                                <p class="text-danger small mt-2 mb-0"><strong>Причина отклонения:</strong> {{ $causeLabels[$f->cause] ?? $f->cause }}</p>
                                            @endif
                                        </div>
                                    @empty
                                        <p class="text-muted">Отклонённых отзывов нет</p>
                                    @endforelse
                                </div>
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

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
            let rejectFeedbackId = null;
            const rejectModal = document.getElementById('rejectReviewModal');
            const rejectionReason = document.getElementById('rejectionReason');
            const rejectionMessage = document.getElementById('rejectionMessage');
            const confirmRejectBtn = document.getElementById('confirmRejectReviewBtn');

            document.getElementById('moderationReviewsContainer')?.addEventListener('click', function (e) {
                const approveBtn = e.target.closest('.btn-approve-review');
                const rejectBtn = e.target.closest('.btn-reject-review');
                if (approveBtn) {
                    const id = approveBtn.getAttribute('data-feedback-id');
                    if (id) approveReview(id, approveBtn.closest('.review-item'));
                }
                if (rejectBtn) {
                    rejectFeedbackId = rejectBtn.getAttribute('data-feedback-id');
                    if (rejectModal && rejectFeedbackId) {
                        rejectionReason.value = '';
                        rejectionMessage.value = '';
                        new bootstrap.Modal(rejectModal).show();
                    }
                }
            });

            if (confirmRejectBtn && rejectModal) {
                confirmRejectBtn.addEventListener('click', function () {
                    const reason = document.getElementById('rejectionReason').value;
                    const messageToClient = document.getElementById('rejectionMessage').value.trim();
                    const cause = reason === 'other' ? (messageToClient || 'Другая причина') : reason;
                    if (!cause) { alert('Укажите причину отклонения'); return; }
                    if (cause.length > 150) { alert('Причина: не более 150 символов'); return; }
                    if (!rejectFeedbackId) return;
                    rejectReview(rejectFeedbackId, cause, messageToClient, function () {
                        bootstrap.Modal.getInstance(rejectModal).hide();
                        rejectFeedbackId = null;
                    });
                });
            }

            function escapeHtml(s) {
                if (s == null) return '';
                var div = document.createElement('div');
                div.textContent = s;
                return div.innerHTML;
            }

            function removeReviewCard(feedbackId) {
                var card = document.querySelector('.review-item[data-feedback-id="' + feedbackId + '"]');
                if (card) {
                    card.remove();
                    var container = document.getElementById('moderationReviewsContainer');
                    if (container && container.querySelectorAll('.review-item').length === 0) {
                        var empty = document.createElement('p');
                        empty.className = 'text-muted';
                        empty.textContent = 'Отзывов на модерации нет';
                        container.appendChild(empty);
                    }
                }
            }

            function removeEmptyMessage(containerId) {
                var container = document.getElementById(containerId);
                if (!container) return;
                var p = container.querySelector('p.text-muted');
                if (p) p.remove();
            }

            function appendPublishedCard(f) {
                removeEmptyMessage('publishedReviewsContainer');
                var ratingStr = (f.rating != null && f.rating !== '') ? (f.rating + ' / 10') : '—';
                var html = '<div class="review-item" data-feedback-id="' + escapeHtml(String(f.id)) + '">' +
                    '<div class="review-header">' +
                    '<span class="review-author">' + escapeHtml(f.author) + '</span>' +
                    '<span class="review-date">' + escapeHtml(f.created_at) + ' · Опубликовано ' + escapeHtml(f.date_public || '') + '</span>' +
                    '</div>' +
                    '<div class="review-rating">' + escapeHtml(ratingStr) + '</div>' +
                    '<div class="review-text">' + escapeHtml(f.text) + '</div>' +
                    '<small class="text-muted">Заказ ' + escapeHtml(f.order_num) + '</small>' +
                    '</div>';
                var container = document.getElementById('publishedReviewsContainer');
                if (container) container.insertAdjacentHTML('beforeend', html);
            }

            function appendRejectedCard(f) {
                removeEmptyMessage('rejectedReviewsContainer');
                var ratingStr = (f.rating != null && f.rating !== '') ? (f.rating + ' / 10') : '—';
                var causeHtml = (f.cause_label || f.cause) ? ('<p class="text-danger small mt-2 mb-0"><strong>Причина отклонения:</strong> ' + escapeHtml(f.cause_label || f.cause) + '</p>') : '';
                var html = '<div class="review-item" data-feedback-id="' + escapeHtml(String(f.id)) + '">' +
                    '<div class="review-header">' +
                    '<span class="review-author">' + escapeHtml(f.author) + '</span>' +
                    '<span class="review-date">' + escapeHtml(f.created_at) + '</span>' +
                    '</div>' +
                    '<div class="review-rating">' + escapeHtml(ratingStr) + '</div>' +
                    '<div class="review-text">' + escapeHtml(f.text) + '</div>' +
                    '<small class="text-muted">Заказ ' + escapeHtml(f.order_num) + '</small>' +
                    causeHtml +
                    '</div>';
                var container = document.getElementById('rejectedReviewsContainer');
                if (container) container.insertAdjacentHTML('beforeend', html);
            }

            function approveReview(id, cardEl) {
                if (!csrf) return;
                fetch('/content-manager/reviews/' + id + '/approve', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({})
                })
                    .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                    .then(function (result) {
                        if (result.ok) {
                            removeReviewCard(id);
                            if (result.data.feedback) appendPublishedCard(result.data.feedback);
                        } else {
                            alert(result.data.message || 'Ошибка');
                        }
                    })
                    .catch(function () { alert('Ошибка сети'); });
            }

            function rejectReview(id, cause, messageToClient, onDone) {
                if (!csrf) return;
                fetch('/content-manager/reviews/' + id + '/reject', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({ cause: cause, message: messageToClient || '' })
                })
                    .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                    .then(function (result) {
                        if (result.ok) {
                            removeReviewCard(id);
                            if (result.data.feedback) appendRejectedCard(result.data.feedback);
                            if (onDone) onDone();
                        } else {
                            alert(result.data.message || 'Ошибка');
                        }
                    })
                    .catch(function () { alert('Ошибка сети'); });
            }
        });
    </script>
@endsection
