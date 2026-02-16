{{-- Заглушка для раздела в разработке (по макету Менеджер по контенту_Личный кабинет/index.html) --}}
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0 fw-semibold">{{ $title ?? 'Раздел' }}</h5>
    </div>
    <div class="card-body text-center py-5">
        <div class="card-icon mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; background: rgba(52, 152, 219, 0.1); color: var(--secondary);">
            <i class="bi bi-wrench"></i>
        </div>
        <h6 class="fw-semibold text-secondary">Раздел в разработке</h6>
        <p class="text-muted mb-0">{{ $description ?? 'Функционал этой страницы будет добавлен позже.' }}</p>
    </div>
</div>
