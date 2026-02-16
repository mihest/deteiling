// Логика страницы Обзор (index)
import {
    vehicles,
    showMessage,
    saveVehicle,
    saveAvatar,
    updateVehicleSelect,
    cleanupModalBackdrop,
    currentPromoDiscount,
    currentPromoService
} from './common.js';

let selectedTimeSlot = null;
let currentOrderId = null;
let occupiedSlotsForDay = [];

document.addEventListener('DOMContentLoaded', function() {
    const orderDetailsModalEl = document.getElementById('orderDetailsModal');
    if (orderDetailsModalEl) {
        orderDetailsModalEl.addEventListener('hidden.bs.modal', cleanupModalBackdrop);
    }
    if (document.getElementById('saveVehicleBtn')) document.getElementById('saveVehicleBtn').addEventListener('click', saveVehicle);
    if (document.getElementById('saveAvatarBtn')) document.getElementById('saveAvatarBtn').addEventListener('click', saveAvatar);
    if (document.getElementById('avatarUpload')) document.getElementById('avatarUpload').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file && document.getElementById('avatarPreviewImg')) {
            const reader = new FileReader();
            reader.onload = function(ev) { document.getElementById('avatarPreviewImg').src = ev.target.result; };
            reader.readAsDataURL(file);
        }
    });
    const selectedVehicleEl = document.getElementById('selectedVehicle');
    if (selectedVehicleEl && typeof window !== 'undefined' && window.vehiclesData) updateVehicleSelect();
    const orderDate = document.getElementById('orderDate');
    const serviceSelect = document.getElementById('serviceType');
    if (orderDate) {
        setDefaultDate();
        orderDate.addEventListener('change', () => {
            loadOccupiedSlots().then(generateTimeSlots);
        });
    }
    if (serviceSelect) {
        serviceSelect.addEventListener('change', () => {
            loadOccupiedSlots().then(generateTimeSlots);
        });
    }
    loadOccupiedSlots().then(generateTimeSlots);
    if (document.getElementById('saveOrderBtn')) document.getElementById('saveOrderBtn').addEventListener('click', saveOrder);
    if (document.getElementById('serviceType')) document.getElementById('serviceType').addEventListener('change', updateCostEstimate);
    if (document.getElementById('urgency')) document.getElementById('urgency').addEventListener('change', updateCostEstimate);

    document.querySelectorAll('.view-order-details').forEach(btn => {
        btn.addEventListener('click', function() {
            showOrderDetails(this);
        });
    });
    document.querySelectorAll('.edit-order').forEach(btn => {
        btn.addEventListener('click', function() {
            editOrder(this.getAttribute('data-order-id'), this.getAttribute('data-order-status'));
        });
    });
    document.querySelectorAll('.cancel-order').forEach(btn => {
        btn.addEventListener('click', function() { cancelOrder(this.getAttribute('data-order-id')); });
    });

    const saveEditOrderBtn = document.getElementById('saveEditOrderBtn');
    if (saveEditOrderBtn) saveEditOrderBtn.addEventListener('click', function() {
        showMessage('Успех', 'Изменения сохранены', 'success');
        bootstrap.Modal.getInstance(document.getElementById('editOrderModal')).hide();
    });
    const editOrderDate = document.getElementById('editOrderDate');
    if (editOrderDate) editOrderDate.addEventListener('change', generateEditTimeSlots);

    setupArchiveOrdersFilters();
});

async function loadOccupiedSlots() {
    occupiedSlotsForDay = [];
    const orderDate = document.getElementById('orderDate');
    const serviceSelect = document.getElementById('serviceType');
    if (!orderDate || !serviceSelect) return;

    const date = orderDate.value;
    const service = serviceSelect.value;
    if (!date || !service) return;

    try {
        const url = `/orders/occupied?date=${encodeURIComponent(date)}&service=${encodeURIComponent(service)}`;
        const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
        if (!response.ok) return;
        const data = await response.json();
        if (Array.isArray(data)) {
            occupiedSlotsForDay = data;
        }
    } catch (e) {
        // в случае ошибки просто считаем, что слотов нет
    }
}

function setupArchiveOrdersFilters() {
    const tbody = document.getElementById('archiveOrdersTbody');
    if (!tbody) return;

    const dateFromEl = document.getElementById('dateFrom');
    const dateToEl = document.getElementById('dateTo');
    const serviceEl = document.getElementById('serviceFilter');
    const statusEl = document.getElementById('statusFilter');

    const apply = () => applyArchiveOrdersFilters(tbody, dateFromEl, dateToEl, serviceEl, statusEl);

    if (dateFromEl) dateFromEl.addEventListener('change', apply);
    if (dateToEl) dateToEl.addEventListener('change', apply);
    if (serviceEl) serviceEl.addEventListener('change', apply);
    if (statusEl) statusEl.addEventListener('change', apply);

    // первичная фильтрация (если какие-то поля уже заполнены браузером)
    apply();
}

function applyArchiveOrdersFilters(tbody, dateFromEl, dateToEl, serviceEl, statusEl) {
    const dateFrom = dateFromEl && dateFromEl.value ? dateFromEl.value : '';
    const dateTo = dateToEl && dateToEl.value ? dateToEl.value : '';
    const service = serviceEl && serviceEl.value ? serviceEl.value : '';
    const status = statusEl && statusEl.value ? statusEl.value : '';

    const rows = Array.from(tbody.querySelectorAll('tr'));
    let visibleCount = 0;

    rows.forEach(row => {
        const rowDate = row.dataset.date || '';
        const rowService = row.dataset.service || '';
        const rowStatus = row.dataset.status || '';

        let ok = true;
        if (dateFrom && rowDate && rowDate < dateFrom) ok = false;
        if (dateTo && rowDate && rowDate > dateTo) ok = false;
        if (service && rowService !== service) ok = false;
        if (status && rowStatus !== status) ok = false;

        row.style.display = ok ? '' : 'none';
        if (ok) visibleCount += 1;
    });

    // строка-заглушка если ничего не найдено
    let emptyRow = tbody.querySelector('tr[data-empty="1"]');
    if (visibleCount === 0) {
        if (!emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.dataset.empty = '1';
            emptyRow.innerHTML = '<td colspan="6" class="text-center text-muted">Заказы по выбранным фильтрам не найдены</td>';
            tbody.appendChild(emptyRow);
        }
        emptyRow.style.display = '';
    } else if (emptyRow) {
        emptyRow.style.display = 'none';
    }
}

function setDefaultDate() {
    const orderDate = document.getElementById('orderDate');
    if (!orderDate) return;
    const today = new Date();
    const nextDay = new Date(today);
    nextDay.setDate(today.getDate() + 1);
    orderDate.value = nextDay.toISOString().slice(0, 10);
    orderDate.min = orderDate.value;
}

function generateTimeSlots() {
    const timeSlots = document.getElementById('timeSlots');
    const orderDate = document.getElementById('orderDate');
    if (!timeSlots || !orderDate) return;
    timeSlots.innerHTML = '';
    selectedTimeSlot = null;
    const date = orderDate.value;
    if (!date) return;
    for (let hour = 8; hour <= 20; hour++) {
        const time = `${String(hour).padStart(2, '0')}:00`;
        const slotElement = document.createElement('div');
        slotElement.className = 'time-slot';
        slotElement.textContent = time;
        slotElement.dataset.time = time;
        if (occupiedSlotsForDay.includes(time)) {
            slotElement.classList.add('occupied');
            slotElement.title = 'Это время уже занято';
        } else {
            slotElement.addEventListener('click', function() {
                document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
                this.classList.add('selected');
                selectedTimeSlot = this.dataset.time;
            });
        }
        timeSlots.appendChild(slotElement);
    }
}

function updateCostEstimate() {}

async function saveOrder() {
    const selectedVehicle = document.getElementById('selectedVehicle');
    const serviceType = document.getElementById('serviceType');
    const orderDate = document.getElementById('orderDate');
    const privacyPolicy = document.getElementById('orderPrivacyPolicy');
    const vehicleId = selectedVehicle && parseInt(selectedVehicle.value);
    const service = currentPromoService || (serviceType && serviceType.value);
    const date = orderDate && orderDate.value;
    if (!vehicleId || !service || !date || !selectedTimeSlot) {
        showMessage('Ошибка', 'Пожалуйста, заполните все поля и выберите время', 'error');
        return;
    }
    if (privacyPolicy && !privacyPolicy.checked) {
        showMessage('Ошибка', 'Необходимо согласие на обработку персональных данных', 'error');
        return;
    }
    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = tokenMeta ? tokenMeta.getAttribute('content') : null;

    try {
        const response = await fetch('/orders', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
            },
            body: JSON.stringify({
                auto_id: vehicleId,
                service,
                date,
                time: selectedTimeSlot.slice(0, 5),
                privacyPolicy: privacyPolicy && privacyPolicy.checked,
            }),
        });

        const data = await response.json().catch(() => ({}));

        if (response.status !== 201) {
            const msg = (data && data.message) || 'Не удалось создать запись';
            showMessage('Ошибка', msg, 'error');
            return;
        }

        const vehicle = vehicles.find(v => v.id === vehicleId);
        const formattedDate = new Date(date).toLocaleDateString('ru-RU');
        let message = `Запись на услугу для ${vehicle ? (vehicle.brand + ' ' + vehicle.model) : 'авто #' + vehicleId} успешно создана на ${formattedDate} в ${selectedTimeSlot}.`;
        if (currentPromoDiscount > 0) message += ` Применена скидка ${currentPromoDiscount}%.`;
        showMessage('Успех', message, 'success');
        bootstrap.Modal.getInstance(document.getElementById('newOrderModal')).hide();
        document.getElementById('newOrderForm').reset();
        setDefaultDate();
        await loadOccupiedSlots();
        generateTimeSlots();
        const serviceTypeContainer = document.getElementById('serviceTypeContainer');
        const promoServiceName = document.getElementById('promoServiceName');
        const newOrderModalTitle = document.getElementById('newOrderModalTitle');
        if (serviceTypeContainer) serviceTypeContainer.style.display = 'block';
        if (promoServiceName) promoServiceName.style.display = 'none';
        if (newOrderModalTitle) newOrderModalTitle.textContent = 'Новая запись на услугу';
    } catch (e) {
        console.log(e)
        showMessage('Ошибка', 'Не удалось создать запись', 'error');
    }
}

function showOrderDetails(button) {
    if (!button) return;
    const id = button.getAttribute('data-order-id') || '';
    const service = button.getAttribute('data-order-service') || '';
    const vehicle = button.getAttribute('data-order-vehicle') || '';
    const date = button.getAttribute('data-order-date') || '';
    const total = button.getAttribute('data-order-total') || '';
    const discount = button.getAttribute('data-order-discount') || '0 ₽';
    const finalCost = button.getAttribute('data-order-final') || total;
    const statusText = button.getAttribute('data-order-status') || '';

    document.getElementById('orderDetailsNumber').textContent = `#${id}`;
    document.getElementById('orderDetailsService').textContent = service;
    document.getElementById('orderDetailsVehicle').textContent = vehicle;
    document.getElementById('orderDetailsDate').textContent = date;
    document.getElementById('orderDetailsTotalCost').textContent = total;
    document.getElementById('orderDetailsDiscount').textContent = discount;
    document.getElementById('orderDetailsFinalCost').textContent = finalCost;

    const statusContainer = document.getElementById('orderDetailsStatus');
    if (statusContainer) {
        const span = document.createElement('span');
        span.classList.add('badge');
        switch (statusText) {
            case 'В работе':
                span.classList.add('bg-success'); break;
            case 'Ожидает':
                span.classList.add('bg-info'); break;
            case 'Завершен':
                span.classList.add('bg-secondary'); break;
            case 'Отменен':
                span.classList.add('bg-danger'); break;
            default:
                span.classList.add('bg-secondary');
        }
        span.textContent = statusText || 'Неизвестно';
        statusContainer.innerHTML = '';
        statusContainer.appendChild(span);
    }
    const orderDetailsModalEl = document.getElementById('orderDetailsModal');
    const orderDetailsModalInstance = bootstrap.Modal.getOrCreateInstance(orderDetailsModalEl);
    orderDetailsModalInstance.show();
}

function editOrder(orderId, status) {
    if (status === 'in-progress') {
        showMessage('Информация', 'Заказ уже в работе и не может быть отредактирован', 'info');
        return;
    }
    currentOrderId = orderId;
    const today = new Date();
    const nextDay = new Date(today);
    nextDay.setDate(today.getDate() + 1);
    const dateStr = nextDay.toISOString().slice(0, 10);
    document.getElementById('editOrderDate').value = dateStr;
    document.getElementById('editOrderDate').min = dateStr;
    generateEditTimeSlots();
    new bootstrap.Modal(document.getElementById('editOrderModal')).show();
}

function generateEditTimeSlots() {
    const editTimeSlots = document.getElementById('editTimeSlots');
    const editOrderDate = document.getElementById('editOrderDate');
    if (!editTimeSlots || !editOrderDate) return;
    editTimeSlots.innerHTML = '';
    const date = editOrderDate.value;
    if (!date) return;
    for (let hour = 8; hour <= 20; hour++) {
        const time = `${String(hour).padStart(2, '0')}:00`;
        const slotElement = document.createElement('div');
        slotElement.className = 'time-slot';
        slotElement.textContent = time;
        slotElement.dataset.time = time;
        if (occupiedSlots.includes(`${date} ${time}`)) {
            slotElement.classList.add('occupied');
        } else {
            slotElement.addEventListener('click', function() {
                document.querySelectorAll('#editTimeSlots .time-slot').forEach(s => s.classList.remove('selected'));
                this.classList.add('selected');
            });
        }
        editTimeSlots.appendChild(slotElement);
    }
}

function cancelOrder(orderId) {
    showMessage('Подтверждение', `Отменить заказ #${orderId}?`, 'warning', function() {
        showMessage('Успех', `Заказ #${orderId} отменен`, 'success');
    });
}
