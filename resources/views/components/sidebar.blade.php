<style>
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
</style>
<nav class="col-md-3 col-lg-2 d-md-block sidebar p-0">
    <div class="position-sticky pt-4">
        <!-- Заголовок пользователя -->
        <div class="d-flex align-items-center mb-4 px-3">
            <div class="user-avatar me-3">
                <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : '' }}" alt="Аватар" id="userAvatarImg">
                <div class="avatar-upload" data-bs-toggle="modal" data-bs-target="#avatarModal">
                    <i class="bi bi-camera"></i>
                </div>
            </div>
            <div>
                <h6 class="text-white mb-1 fw-semibold">{{ auth()->user()->first_name . ' ' . auth()->user()->last_name }}</h6>

                @if (auth()->user()->hasRole('user'))
                    <small class="text-white-50">Клиент</small>
                @elseif (auth()->user()->hasRole('manager'))
                    <small class="text-white-50">Менеджер</small>
                @elseif (auth()->user()->hasRole('content_manager'))
                    <small class="text-white-50">Менеджер по контенту</small>
                @elseif (auth()->user()->hasRole('admin'))
                    <small class="text-white-50">Администратор</small>
                @endif
            </div>
        </div>

        <!-- Меню -->
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}" data-tab="overview">
                    <i class="bi bi-speedometer2"></i>
                    <span class="nav-link-text">Обзор</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('profile.cars') ? 'active' : '' }}" href="{{ route('profile.cars') }}" data-tab="vehicles">
                    <i class="bi bi-car-front"></i>
                    <span class="nav-link-text">Мои автомобили</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('profile.bonuses') ? 'active' : '' }}" href="{{ route('profile.bonuses') }}" data-tab="bonuses">
                    <i class="bi bi-gift"></i>
                    <span class="nav-link-text">Бонусы и скидки</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('profile.bonus_program') ? 'active' : '' }}" href="{{ route('profile.bonus_program') }}" data-tab="loyalty">
                    <i class="bi bi-award"></i>
                    <span class="nav-link-text">Программа лояльности</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('profile.reviews') ? 'active' : '' }}" href="{{ route('profile.reviews') }}" data-tab="reviews">
                    <i class="bi bi-chat-dots"></i>
                    <span class="nav-link-text">Мои отзывы</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('profile.documents') ? 'active' : '' }}" href="{{ route('profile.documents') }}" data-tab="documents">
                    <i class="bi bi-folder"></i>
                    <span class="nav-link-text">Мои документы</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('profile.settings') ? 'active' : '' }}" href="{{ route('profile.settings') }}" data-tab="settings">
                    <i class="bi bi-gear"></i>
                    <span class="nav-link-text">Настройки</span>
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
<div class="modal fade" id="avatarModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-semibold">Изменение аватара</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="text-center mb-3"><div class="avatar-preview mx-auto"><img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Аватар" id="avatarPreviewImg"></div></div>
                <div class="mb-3"><label for="avatarUpload" class="form-label">Выберите изображение</label><input class="form-control" type="file" id="avatarUpload" accept="image/*"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveAvatarBtn" onclick="saveAvatar()">Сохранить</button>
            </div>
        </div>
    </div>
</div>
<script>
    const input = document.querySelector("#avatarUpload")
    const preview = document.querySelector('#avatarPreviewImg')
    input.addEventListener('change', (e) => {
        preview.src = URL.createObjectURL(input.files[0])
    })
</script>
