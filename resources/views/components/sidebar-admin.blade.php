<nav class="col-md-3 col-lg-2 d-md-block sidebar p-0">
    <div class="position-sticky pt-4">
        <div class="d-flex align-items-center mb-4 px-3">
            <div class="user-avatar me-3">
                @php
                    $name = auth()->user()->full_name();
                    $initials = mb_substr($name, 0, 1) . mb_substr(mb_strstr($name, ' ') ? trim(mb_strstr($name, ' ')) : $name, 0, 1);
                @endphp
                <span>{{ $initials ?: 'АП' }}</span>
            </div>
            <div class="user-info">
                <div class="user-name text-white fw-semibold">{{ auth()->user()->first_name ?? '' }}</div>
                <div class="user-name text-white fw-semibold">{{ auth()->user()->last_name ?? '' }}</div>
                <small class="user-role text-white-50">Системный администратор</small>
            </div>
        </div>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.overview') ? 'active' : '' }}" href="{{ route('admin.overview') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span class="nav-link-text">Обзор системы</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.employees') ? 'active' : '' }}" href="{{ route('admin.employees') }}">
                    <i class="bi bi-people"></i>
                    <span class="nav-link-text">Сотрудники</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.access') ? 'active' : '' }}" href="{{ route('admin.access') }}">
                    <i class="bi bi-key"></i>
                    <span class="nav-link-text">Управление доступом</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.backup') ? 'active' : '' }}" href="{{ route('admin.backup') }}">
                    <i class="bi bi-gear"></i>
                    <span class="nav-link-text">Резервное копирование</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.logs') ? 'active' : '' }}" href="{{ route('admin.logs') }}">
                    <i class="bi bi-journal-text"></i>
                    <span class="nav-link-text">Логи системы</span>
                </a>
            </li>
            <li class="nav-item mt-3">
                <a class="nav-link" href="#" data-logout>
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="nav-link-text">Выйти</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
