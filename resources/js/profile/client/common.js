// Общие данные и функции для всех страниц личного кабинета клиента

// Данные автомобилей (загружаются с сервера через window.vehiclesData)
export let vehicles = [];

export const servicePrices = {
    'ceramic': { base: 30000, express: 5000, urgent: 10000 },
    'polishing': { base: 12000, express: 3000, urgent: 6000 },
    'cleaning': { base: 8000, express: 2000, urgent: 4000 },
    'protection': { base: 7000, express: 1500, urgent: 3000 },
    'complex': { base: 45000, express: 8000, urgent: 15000 }
};

// Данные истории бонусов (загружаются с сервера через window.bonusHistoriesData)
export let bonusHistory = [];

export const occupiedSlots = [
    "2024-04-20 10:00",
    "2024-04-20 14:00",
    "2024-04-21 09:00",
    "2024-04-21 16:00"
];

export let currentVehicleId = null;
export let currentPromoDiscount = 0;
export let currentPromoService = null;

/** Убирает лишнее затемнение и разблокирует страницу, когда НЕ осталось открытых модалок */
export function cleanupModalBackdrop() {
    // Даем Bootstrap завершить анимацию и переключение классов
    setTimeout(() => {
        const anyOpen = document.querySelector('.modal.show');
        // Если ещё есть открытые модалки (например, родительская archiveOrdersModal),
        // ничего не чистим, чтобы не пропало затемнение под ними
        if (anyOpen) return;

        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    }, 10);
}

export function showMessage(title, text, type, callback) {
    const modalHtml = `
        <div class="modal fade" id="messageModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold">${title}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>${text}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-${type === 'error' ? 'danger' : type === 'warning' ? 'warning' : type === 'info' ? 'primary' : 'success'}" data-bs-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    const existingModal = document.getElementById('messageModal');
    if (existingModal) existingModal.remove();
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    const messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
    messageModal.show();
    document.getElementById('messageModal').addEventListener('hidden.bs.modal', function() {
        if (callback) callback();
        this.remove();
    });
}

export function downloadDocument(filename) {
    showMessage('Скачивание', `Документ "${filename}" будет скачан`, 'info');
}

export function generateAndDownloadDocument(filename, type) {
    if (type === 'contract') generateContract();
    else if (type === 'act') generateAct();
    showMessage('Скачивание', `Документ "${filename}" сгенерирован и будет скачан`, 'success');
}

function generateContract() {
    return `ДОГОВОР ОКАЗАНИЯ УСЛУГ №2456\nг. Москва 15 апреля 2024 г.\n...`;
}

function generateAct() {
    return `АКТ ВЫПОЛНЕННЫХ РАБОТ №2456\nг. Москва 20 апреля 2024 г.\n...`;
}

export function openReviewModal(orderId) {
    const reviewOrder = document.getElementById('reviewOrder');
    const reviewModalEl = document.getElementById('reviewModal');
    if (!reviewOrder || !reviewModalEl) return;

    reviewOrder.value = orderId;
    const archiveModalEl = document.getElementById('archiveOrdersModal');
    const archiveIsOpen = archiveModalEl && archiveModalEl.classList.contains('show');

    const reviewModal = bootstrap.Modal.getOrCreateInstance(reviewModalEl);
    reviewModal.show();

    if (archiveIsOpen && archiveModalEl) {
        archiveModalEl.classList.add('modal-under');
    }

    reviewModalEl.addEventListener('hidden.bs.modal', function onReviewModalHidden() {
        if (archiveModalEl) archiveModalEl.classList.remove('modal-under');
        reviewModalEl.removeEventListener('hidden.bs.modal', onReviewModalHidden);
    }, { once: true });
}

export function openOrderFromPromo(service, discount, serviceName) {
    currentPromoDiscount = discount;
    currentPromoService = service;
    const serviceType = document.getElementById('serviceType');
    const serviceTypeContainer = document.getElementById('serviceTypeContainer');
    const promoServiceName = document.getElementById('promoServiceName');
    const promoServiceNameText = document.getElementById('promoServiceNameText');
    const newOrderModalTitle = document.getElementById('newOrderModalTitle');
    if (serviceType) serviceType.value = service;
    if (serviceTypeContainer) serviceTypeContainer.style.display = 'none';
    if (promoServiceNameText) promoServiceNameText.textContent = serviceName;
    if (promoServiceName) promoServiceName.style.display = 'block';
    if (newOrderModalTitle) newOrderModalTitle.textContent = 'Запись по акции';
    const newOrderModal = document.getElementById('newOrderModal');
    if (newOrderModal) new bootstrap.Modal(newOrderModal).show();
}

export function updateVehicleSelect() {
    const el = document.getElementById('selectedVehicle');
    if (!el) return;
    el.innerHTML = '<option value="">Выберите автомобиль</option>';
    vehicles.forEach(vehicle => {
        const option = document.createElement('option');
        option.value = vehicle.id;
        option.textContent = `${vehicle.brand} ${vehicle.model} (${vehicle.licensePlate || 'без номера'})`;
        el.appendChild(option);
    });
}

export function saveAvatar() {
    const input = document.getElementById('avatarUpload');
    const userImg = document.getElementById('userAvatarImg');
    const settingsImg = document.getElementById('settingsAvatarImg');
    if (!input || !input.files[0]) { showMessage('Ошибка', 'Выберите изображение', 'error'); return; }

    const file = input.files[0];
    const formData = new FormData();
    formData.append('avatar', file);

    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = tokenMeta ? tokenMeta.getAttribute('content') : null;

    fetch('/settings/avatar', {
        method: 'POST',
        headers: {
            ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
            'Accept': 'application/json',
        },
        body: formData
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Upload failed');
            }
            return response.json();
        })
        .then(data => {
            if (data.url) {
                if (userImg) userImg.src = data.url;
                if (settingsImg) settingsImg.src = data.url;
                showMessage('Успех', 'Аватар обновлён', 'success');
            } else {
                showMessage('Ошибка', 'Не удалось обновить аватар', 'error');
            }
        })
        .catch(() => {
            showMessage('Ошибка', 'Не удалось загрузить файл', 'error');
        })
        .finally(() => {
            const m = document.getElementById('avatarModal');
            if (m && bootstrap.Modal.getInstance(m)) bootstrap.Modal.getInstance(m).hide();
        });
}

export async function saveVehicle() {
    const vehicleIdEl = document.getElementById('vehicleId');
    const idVal = vehicleIdEl && vehicleIdEl.value;
    currentVehicleId = idVal ? parseInt(idVal, 10) : null;
    const brand = document.getElementById('brand') && document.getElementById('brand').value;
    const model = document.getElementById('model') && document.getElementById('model').value;
    const year = document.getElementById('year') && parseInt(document.getElementById('year').value, 10);
    const color = document.getElementById('color') && document.getElementById('color').value;
    const vin = document.getElementById('vin') && document.getElementById('vin').value;
    const licensePlate = document.getElementById('licensePlate') && document.getElementById('licensePlate').value;
    const privacyPolicy = document.getElementById('vehiclePrivacyPolicy') && document.getElementById('vehiclePrivacyPolicy').checked;
    if (!brand || !model || !year || !color) { showMessage('Ошибка', 'Заполните все обязательные поля', 'error'); return; }
    if (!privacyPolicy) { showMessage('Ошибка', 'Необходимо согласие на обработку персональных данных', 'error'); return; }

    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = tokenMeta ? tokenMeta.getAttribute('content') : null;

    const payload = {
        brand,
        model,
        year,
        color,
        licensePlate: licensePlate || '',
    };

    const url = currentVehicleId ? `/cars/${currentVehicleId}` : '/cars';
    const method = currentVehicleId ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
            },
            body: JSON.stringify(payload),
        });

        const data = await response.json();
        if (!response.ok) {
            const msg = (data && data.message) || 'Не удалось сохранить автомобиль';
            showMessage('Ошибка', msg, 'error');
            return;
        }

        if (currentVehicleId) {
            const index = vehicles.findIndex(v => v.id === currentVehicleId);
            if (index !== -1) {
                vehicles[index] = Object.assign({}, vehicles[index], data);
            }
            showMessage('Успех', 'Автомобиль обновлён', 'success');
        } else {
            vehicles.push(data);
            showMessage('Успех', 'Автомобиль добавлен', 'success');
        }

        const modalEl = document.getElementById('vehicleModal');
        if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal.getInstance(modalEl)) bootstrap.Modal.getInstance(modalEl).hide();
        updateVehicleSelect();
    } catch (e) {
        showMessage('Ошибка', 'Не удалось сохранить автомобиль', 'error');
    }
}

// Для глобального доступа из onclick в blade (документы, бонусы и т.д.)
if (typeof window !== 'undefined') {
    window.downloadDocument = downloadDocument;
    window.generateAndDownloadDocument = generateAndDownloadDocument;
    window.openReviewModal = openReviewModal;
    window.openOrderFromPromo = openOrderFromPromo;
    window.showMessage = showMessage;
    window.saveAvatar = saveAvatar;
    window.saveVehicle = saveVehicle;
    window.updateVehicleSelect = updateVehicleSelect;
}

// Глобальная логика выхода (кнопка "Выйти" на всех страницах ЛК)
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', () => {
        const logoutBtn = document.getElementById('logoutBtn');
        const logoutForm = document.getElementById('logoutForm');
        if (logoutBtn && logoutForm) {
            logoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                logoutForm.submit();
            });
        }
    });
}
