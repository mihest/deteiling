@extends('layouts.app')

@section('title', 'Панель администратора | Сотрудники')

@section('content')
    @include('profile.admin._styles')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar-admin')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.overview') }}">Главная</a></li>
                        <li class="breadcrumb-item active">Сотрудники</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">Сотрудники</h1>
                    <a href="{{ route('logout') }}" class="btn btn-outline-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0 fw-semibold">Управление сотрудниками</h5>
                    <button class="btn btn-success" id="addEmployeeBtn" data-bs-toggle="modal" data-bs-target="#employeeModal">
                        <i class="bi bi-person-plus me-2"></i>Добавить сотрудника
                    </button>
                </div>

                <form method="get" action="{{ route('admin.employees') }}" id="filterForm">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="positionFilter" class="form-label">Должность</label>
                                    <select class="form-select" name="position" id="positionFilter">
                                        <option value="all" {{ request('position', 'all') === 'all' ? 'selected' : '' }}>Все должности</option>
                                        <option value="master" {{ request('position') === 'master' ? 'selected' : '' }}>Мастер</option>
                                        <option value="manager" {{ request('position') === 'manager' ? 'selected' : '' }}>Менеджер по заявкам</option>
                                        <option value="content_manager" {{ request('position') === 'content_manager' ? 'selected' : '' }}>Менеджер по контенту</option>
                                        <option value="admin" {{ request('position') === 'admin' ? 'selected' : '' }}>Системный администратор</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="statusFilter" class="form-label">Статус</label>
                                    <select class="form-select" name="status" id="statusFilter">
                                        <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Все статусы</option>
                                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Активен</option>
                                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Неактивен</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="employeeSearch" class="form-label">Поиск</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="search" id="employeeSearch" placeholder="ФИО, логин..." value="{{ request('search') }}">
                                        <button class="btn btn-outline-secondary" type="button" id="clearSearchBtn" title="Очистить">
                                            <i class="bi bi-x"></i>
                                        </button>
                                        <button class="btn btn-primary" type="submit">
                                            <i class="bi bi-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0 fw-semibold">Список сотрудников</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ФИО</th>
                                        <th>Должность</th>
                                        <th>Дата регистрации</th>
                                        <th>Статус</th>
                                        <th>Логин</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody id="employeesTable">
                                    @forelse($employees as $emp)
                                        @php
                                            $roleName = $emp->role->name ?? '';
                                            $roleLabel = $roleLabels[$roleName] ?? $roleName;
                                            $birthDate = $emp->birthday_date ? \Carbon\Carbon::parse($emp->birthday_date)->format('Y-m-d') : '';
                                            $exp = ($roleName === 'master' && $emp->worker) ? $emp->worker->experience : '';
                                        @endphp
                                        <tr data-id="{{ $emp->id }}"
                                            data-last-name="{{ e($emp->last_name) }}"
                                            data-first-name="{{ e($emp->first_name) }}"
                                            data-patronymic="{{ e($emp->patronymic ?? '') }}"
                                            data-birth-date="{{ $birthDate }}"
                                            data-position="{{ $roleName }}"
                                            data-email="{{ e($emp->email) }}"
                                            data-tel="{{ e($emp->tel ?? '') }}"
                                            data-experience="{{ $exp }}">
                                            <td class="fw-semibold">{{ trim($emp->last_name . ' ' . $emp->first_name . ' ' . ($emp->patronymic ?? '')) }}</td>
                                            <td>{{ $roleLabel }}</td>
                                            <td>{{ $emp->created_at ? $emp->created_at->format('d.m.Y') : '—' }}</td>
                                            <td>
                                                <span class="badge bg-success status-badge">Активен</span>
                                            </td>
                                            <td>{{ $emp->login ?? $emp->email }}</td>
                                            <td class="employee-actions">
                                                <button type="button" class="btn btn-sm btn-outline-primary me-1 btn-edit-employee" data-id="{{ $emp->id }}" title="Редактировать">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-employee" data-id="{{ $emp->id }}" title="Удалить">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">Сотрудников не найдено</td>
                                        </tr>
                                    @endforelse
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
    @include('profile.admin.modals')
@endpush

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var csrf = document.querySelector('meta[name="csrf-token"]') && document.querySelector('meta[name="csrf-token"]').content;

            // Модалка сообщений (как на других страницах)
            function showMessage(title, text, type, callback) {
                type = type || 'success';
                var titleEl = document.getElementById('adminMessageModalTitle');
                var bodyEl = document.getElementById('adminMessageModalBody');
                var btnEl = document.getElementById('adminMessageModalBtn');
                var modalEl = document.getElementById('adminMessageModal');
                if (!titleEl || !bodyEl || !btnEl || !modalEl) return;
                titleEl.textContent = title;
                bodyEl.textContent = text;
                btnEl.className = 'btn ' + (type === 'error' ? 'btn-danger' : type === 'warning' ? 'btn-warning' : type === 'info' ? 'btn-primary' : 'btn-success');
                btnEl.textContent = 'OK';
                var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modal.show();
                var onHidden = function () {
                    modalEl.removeEventListener('hidden.bs.modal', onHidden);
                    if (callback) callback();
                };
                modalEl.addEventListener('hidden.bs.modal', onHidden);
            }

            // Показать/скрыть блок специализации для мастера
            var positionSelect = document.getElementById('position');
            var masterFields = document.getElementById('masterFields');
            var employeeModalTitle = document.getElementById('employeeModalTitle');
            var employeeForm = document.getElementById('employeeForm');
            var employeeIdInput = document.getElementById('employeeId');
            if (positionSelect && masterFields) {
                positionSelect.addEventListener('change', function () {
                    masterFields.style.display = this.value === 'master' ? 'block' : 'none';
                });
                masterFields.style.display = positionSelect.value === 'master' ? 'block' : 'none';
            }

            // Кнопка «Добавить сотрудника» — сброс формы и заголовка
            document.getElementById('addEmployeeBtn') && document.getElementById('addEmployeeBtn').addEventListener('click', function () {
                if (employeeModalTitle) employeeModalTitle.textContent = 'Добавить сотрудника';
                if (employeeIdInput) employeeIdInput.value = '';
                if (employeeForm) employeeForm.reset();
                if (masterFields) masterFields.style.display = positionSelect && positionSelect.value === 'master' ? 'block' : 'none';
            });

            // Редактирование: открыть ту же модалку с заполненной формой
            document.querySelectorAll('.btn-edit-employee').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var row = this.closest('tr');
                    if (!row) return;
                    if (employeeModalTitle) employeeModalTitle.textContent = 'Редактировать сотрудника';
                    if (employeeIdInput) employeeIdInput.value = row.getAttribute('data-id') || '';
                    document.getElementById('lastName').value = row.getAttribute('data-last-name') || '';
                    document.getElementById('firstName').value = row.getAttribute('data-first-name') || '';
                    document.getElementById('middleName').value = row.getAttribute('data-patronymic') || '';
                    document.getElementById('birthDate').value = row.getAttribute('data-birth-date') || '';
                    document.getElementById('position').value = row.getAttribute('data-position') || '';
                    document.getElementById('employeeEmail').value = row.getAttribute('data-email') || '';
                    document.getElementById('employeeTel').value = row.getAttribute('data-tel') || '';
                    var expEl = document.getElementById('experience');
                    if (expEl) expEl.value = row.getAttribute('data-experience') || '';
                    if (masterFields) masterFields.style.display = row.getAttribute('data-position') === 'master' ? 'block' : 'none';
                    var modal = bootstrap.Modal.getInstance(document.getElementById('employeeModal')) || new bootstrap.Modal(document.getElementById('employeeModal'));
                    modal.show();
                });
            });

            // Очистить поиск и отправить форму
            var clearSearchBtn = document.getElementById('clearSearchBtn');
            var filterForm = document.getElementById('filterForm');
            var employeeSearch = document.getElementById('employeeSearch');
            if (clearSearchBtn && filterForm && employeeSearch) {
                clearSearchBtn.addEventListener('click', function () {
                    employeeSearch.value = '';
                    filterForm.submit();
                });
            }

            // Сохранение сотрудника (POST — создание, PUT — обновление)
            var saveEmployeeBtn = document.getElementById('saveEmployeeBtn');
            var employeeModalEl = document.getElementById('employeeModal');
            if (saveEmployeeBtn) {
                saveEmployeeBtn.addEventListener('click', function () {
                    var lastName = document.getElementById('lastName').value.trim();
                    var firstName = document.getElementById('firstName').value.trim();
                    var middleName = document.getElementById('middleName').value.trim();
                    var birthDate = document.getElementById('birthDate').value;
                    var position = document.getElementById('position').value;
                    var email = document.getElementById('employeeEmail').value.trim();
                    var tel = document.getElementById('employeeTel').value.trim();
                    var experience = document.getElementById('experience');
                    experience = experience ? experience.value : '';

                    if (!lastName || !firstName || !position || !email || !tel) {
                        showMessage('Ошибка', 'Заполните обязательные поля: Фамилия, Имя, Должность, Email, Телефон.', 'error');
                        return;
                    }

                    var payload = {
                        last_name: lastName,
                        first_name: firstName,
                        patronymic: middleName || null,
                        birth_date: birthDate || null,
                        position: position,
                        email: email,
                        tel: tel
                    };
                    if (position === 'master' && experience !== '') payload.experience = parseInt(experience, 10);

                    var id = employeeIdInput && employeeIdInput.value ? employeeIdInput.value : null;
                    var url = id ? '{{ url("/admin/employees") }}/' + id : '{{ route("admin.employees.store") }}';
                    var method = id ? 'PUT' : 'POST';

                    saveEmployeeBtn.disabled = true;
                    fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify(payload)
                    })
                        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, status: r.status, data: d }; }); })
                        .then(function (result) {
                            saveEmployeeBtn.disabled = false;
                            if (result.ok && result.data.success) {
                                if (employeeModalEl) {
                                    var modal = bootstrap.Modal.getInstance(employeeModalEl);
                                    if (modal) modal.hide();
                                }
                                if (result.data.user) {
                                    var msg = result.data.message + '\n\nЛогин: ' + result.data.user.login + '\nПароль: ' + result.data.user.password + '\n\nСохраните пароль и передайте сотруднику.';
                                    showMessage('Успех', msg, 'success', function () { window.location.reload(); });
                                } else {
                                    showMessage('Успех', result.data.message, 'success', function () { window.location.reload(); });
                                }
                            } else {
                                var errText = result.data.message || (result.data.errors ? Object.values(result.data.errors).flat().join('\n') : 'Ошибка при сохранении.');
                                showMessage('Ошибка', errText, 'error');
                            }
                        })
                        .catch(function () {
                            saveEmployeeBtn.disabled = false;
                            showMessage('Ошибка', 'Ошибка сети.', 'error');
                        });
                });
            }

            // Удаление (заглушка)
            document.querySelectorAll('.btn-delete-employee').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    showMessage('Подтверждение', 'Удаление сотрудника будет реализовано в следующей версии.', 'info');
                });
            });
        });
    </script>
@endsection
