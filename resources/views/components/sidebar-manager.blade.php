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
                <h6 class="text-white mb-1 fw-semibold">{{ auth()->user()->full_name() }}</h6>
                <small class="text-white-50">Менеджер по заявкам</small>
            </div>
        </div>

        <!-- Меню -->
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('manager.overview') ? 'active' : '' }}" href="{{ route('manager.overview') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span class="nav-link-text">Обзор</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('manager.schedule') ? 'active' : '' }}" href="{{ route('manager.schedule') }}">
                    <i class="bi bi-calendar-week"></i>
                    <span class="nav-link-text">Расписание мастеров</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('manager.orders') ? 'active' : '' }}" href="{{ route('manager.orders') }}">
                    <i class="bi bi-clipboard-check"></i>
                    <span class="nav-link-text">Управление заявками</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('manager.documents') ? 'active' : '' }}" href="{{ route('manager.documents') }}">
                    <i class="bi bi-folder"></i>
                    <span class="nav-link-text">Документы</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('manager.reports') ? 'active' : '' }}" href="{{ route('manager.reports') }}">
                    <i class="bi bi-graph-up"></i>
                    <span class="nav-link-text">Отчеты</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('manager.settings') ? 'active' : '' }}" href="{{ route('manager.settings') }}">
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
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Изменение аватара</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <div class="avatar-preview mx-auto">
                        <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : '' }}" alt="Аватар" id="avatarPreviewImg">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="avatarUpload" class="form-label">Выберите изображение</label>
                    <input class="form-control" type="file" id="avatarUpload" accept="image/*">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveAvatarBtn" onclick="saveAvatar()">Сохранить</button>
            </div>
        </div>
    </div>
</div>

<script>
    const inputManagerAvatar = document.querySelector("#avatarUpload");
    const previewManagerAvatar = document.querySelector('#avatarPreviewImg');
    if (inputManagerAvatar && previewManagerAvatar) {
        inputManagerAvatar.addEventListener('change', () => {
            if (inputManagerAvatar.files[0]) {
                previewManagerAvatar.src = URL.createObjectURL(inputManagerAvatar.files[0]);
            }
        });
    }
</script>

