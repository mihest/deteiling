// Логика страницы "Управление заявками" для менеджера по заявкам

import { cleanupModalBackdrop } from '../client/common';

document.addEventListener('DOMContentLoaded', () => {
    const data = window.ordersData || { new: [], assigned: [], completed: [], rejected: [] };

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    const newOrdersContainer = document.getElementById('newOrdersContainer');
    const assignedOrdersContainer = document.getElementById('assignedOrdersContainer');
    const completedOrdersContainer = document.getElementById('completedOrdersContainer');
    const rejectedOrdersContainer = document.getElementById('rejectedOrdersContainer');

    const orderDetailsModalEl = document.getElementById('orderDetailsModal');
    const orderDetailsModal = orderDetailsModalEl ? new bootstrap.Modal(orderDetailsModalEl) : null;
    const orderDetailsId = document.getElementById('orderDetailsId');
    const orderNumber = document.getElementById('orderNumber');
    const orderService = document.getElementById('orderService');
    const orderVehicle = document.getElementById('orderVehicle');
    const orderDate = document.getElementById('orderDate');
    const orderStatus = document.getElementById('orderStatus');
    const orderClient = document.getElementById('orderClient');
    const orderPhone = document.getElementById('orderPhone');
    const orderEmail = document.getElementById('orderEmail');

    // Модалки операций по заявке
    const assignMasterModalEl = document.getElementById('assignMasterModal');
    const assignMasterModal = assignMasterModalEl ? new bootstrap.Modal(assignMasterModalEl) : null;
    const assignOrderIdSpan = document.getElementById('assignOrderId');
    const selectedMaster = document.getElementById('selectedMaster');
    const assignmentNotes = document.getElementById('assignmentNotes');
    const confirmAssignMasterBtn = document.getElementById('confirmAssignMasterBtn');

    const rejectOrderModalEl = document.getElementById('rejectOrderModal');
    const rejectOrderModal = rejectOrderModalEl ? new bootstrap.Modal(rejectOrderModalEl) : null;
    const rejectOrderIdSpan = document.getElementById('rejectOrderId');
    const rejectionReason = document.getElementById('rejectionReason');
    const rejectionDetails = document.getElementById('rejectionDetails');
    const confirmRejectOrderBtn = document.getElementById('confirmRejectOrderBtn');

    const rescheduleModalEl = document.getElementById('rescheduleModal');
    const rescheduleModal = rescheduleModalEl ? new bootstrap.Modal(rescheduleModalEl) : null;
    const rescheduleOrderIdSpan = document.getElementById('rescheduleOrderId');
    const newDateInput = document.getElementById('newDate');
    const newTimeInput = document.getElementById('newTime');
    const rescheduleReason = document.getElementById('rescheduleReason');
    const confirmRescheduleBtn = document.getElementById('confirmRescheduleBtn');

    let currentOrderId = null;
    let currentOrderType = null;

    function formatDate(dateStr) {
        const d = new Date(dateStr);
        return d.toLocaleDateString('ru-RU', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
        });
    }

    function formatTime(dateStr) {
        const d = new Date(dateStr);
        return d.toLocaleTimeString('ru-RU', {
            hour: '2-digit',
            minute: '2-digit',
        });
    }

    function formatDateTime(dateStr) {
        return `${formatDate(dateStr)} ${formatTime(dateStr)}`;
    }

    function renderNewOrders() {
        if (!newOrdersContainer) return;
        newOrdersContainer.innerHTML = '';

        if (!data.new || data.new.length === 0) {
            newOrdersContainer.innerHTML = '<p class="text-center text-muted py-4">Нет новых заявок</p>';
            return;
        }

        data.new.forEach(order => {
            const orderCard = document.createElement('div');
            orderCard.className = 'card order-card';
            orderCard.innerHTML = `
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title fw-bold">Заявка #${order.id}</h5>
                            <p class="card-text text-muted mb-1">${order.service} • ${order.vehicle}</p>
                            <p class="card-text text-muted mb-0">Клиент: ${order.client}</p>
                        </div>
                        <div>
                            <span class="badge bg-success status-badge">Новая</span>
                        </div>
                    </div>

                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <div class="fw-bold text-primary">${formatDate(order.date)}</div>
                            <small class="text-muted">Дата</small>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-primary">${formatTime(order.date)}</div>
                            <small class="text-muted">Время</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button class="btn btn-sm btn-outline-primary me-2 view-order-details" data-order-id="${order.id}">
                            <i class="bi bi-eye me-1"></i>Подробнее
                        </button>
                    </div>
                </div>
            `;

            newOrdersContainer.appendChild(orderCard);
        });
    }

    function renderAssignedOrders() {
        if (!assignedOrdersContainer) return;
        assignedOrdersContainer.innerHTML = '';

        if (!data.assigned || data.assigned.length === 0) {
            assignedOrdersContainer.innerHTML = '<p class="text-center text-muted py-4">Нет назначенных заявок</p>';
            return;
        }

        data.assigned.forEach(order => {
            const orderCard = document.createElement('div');
            orderCard.className = 'card order-card';
            orderCard.innerHTML = `
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title fw-bold">Заявка #${order.id}</h5>
                            <p class="card-text text-muted mb-1">${order.service} • ${order.vehicle}</p>
                            <p class="card-text text-muted mb-0">Клиент: ${order.client}</p>
                        </div>
                        <div>
                            <span class="badge bg-success status-badge">Назначена</span>
                        </div>
                    </div>

                    <div class="row text-center mb-3">
                        <div class="col-4">
                            <div class="fw-bold text-primary">${formatDate(order.date)}</div>
                            <small class="text-muted">Дата</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-primary">${formatTime(order.date)}</div>
                            <small class="text-muted">Время</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-primary">${order.master || '-'}</div>
                            <small class="text-muted">Мастер</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button class="btn btn-sm btn-outline-primary me-2 view-order-details" data-order-id="${order.id}">
                            <i class="bi bi-eye me-1"></i>Подробнее
                        </button>
                    </div>
                </div>
            `;

            assignedOrdersContainer.appendChild(orderCard);
        });
    }

    function renderCompletedOrders() {
        if (!completedOrdersContainer) return;
        completedOrdersContainer.innerHTML = '';

        if (!data.completed || data.completed.length === 0) {
            completedOrdersContainer.innerHTML = '<p class="text-center text-muted py-4">Нет завершенных заявок</p>';
            return;
        }

        data.completed.forEach(order => {
            const orderCard = document.createElement('div');
            orderCard.className = 'card order-card';
            orderCard.innerHTML = `
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title fw-bold">Заявка #${order.id}</h5>
                            <p class="card-text text-muted mb-1">${order.service} • ${order.vehicle}</p>
                            <p class="card-text text-muted mb-0">Клиент: ${order.client}</p>
                        </div>
                        <div>
                            <span class="badge bg-success status-badge">Завершена</span>
                        </div>
                    </div>

                    <div class="row text-center mb-3">
                        <div class="col-4">
                            <div class="fw-bold text-primary">${formatDate(order.date)}</div>
                            <small class="text-muted">Дата</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-primary">${formatTime(order.date)}</div>
                            <small class="text-muted">Время</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-primary">${order.master || '-'}</div>
                            <small class="text-muted">Мастер</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button class="btn btn-sm btn-outline-primary me-2 view-order-details" data-order-id="${order.id}">
                            <i class="bi bi-eye me-1"></i>Подробнее
                        </button>
                    </div>
                </div>
            `;

            completedOrdersContainer.appendChild(orderCard);
        });
    }

    function renderRejectedOrders() {
        if (!rejectedOrdersContainer) return;
        rejectedOrdersContainer.innerHTML = '';

        if (!data.rejected || data.rejected.length === 0) {
            rejectedOrdersContainer.innerHTML = '<p class="text-center text-muted py-4">Нет отклоненных заявок</p>';
            return;
        }

        data.rejected.forEach(order => {
            const reasonText = order.reason || 'Причина не указана';
            const detailsText = order.reasonDetails ? `<br><strong>Детали:</strong> ${order.reasonDetails}` : '';

            const orderCard = document.createElement('div');
            orderCard.className = 'card order-card';
            orderCard.innerHTML = `
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title fw-bold">Заявка #${order.id}</h5>
                            <p class="card-text text-muted mb-1">${order.service} • ${order.vehicle}</p>
                            <p class="card-text text-muted mb-0">Клиент: ${order.client}</p>
                        </div>
                        <div>
                            <span class="badge bg-danger status-badge">Отклонена</span>
                        </div>
                    </div>

                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <div class="fw-bold text-primary">${formatDate(order.date)}</div>
                            <small class="text-muted">Дата</small>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-primary">${formatTime(order.date)}</div>
                            <small class="text-muted">Время</small>
                        </div>
                    </div>

                    <div class="mb-3 text-start">
                        <strong>Причина отказа:</strong> ${reasonText}
                        ${detailsText}
                    </div>

                    <div class="d-flex justify-content-end">
                        <button class="btn btn-sm btn-outline-primary view-order-details" data-order-id="${order.id}">
                            <i class="bi bi-eye me-1"></i>Подробнее
                        </button>
                    </div>
                </div>
            `;

            rejectedOrdersContainer.appendChild(orderCard);
        });
    }

    function renderAll() {
        renderNewOrders();
        renderAssignedOrders();
        renderCompletedOrders();
        renderRejectedOrders();
    }

    function findOrder(orderId) {
        let order = data.new.find(o => o.id === orderId);
        currentOrderType = 'new';

        if (!order) {
            order = data.assigned.find(o => o.id === orderId);
            currentOrderType = 'assigned';
        }
        if (!order) {
            order = data.completed.find(o => o.id === orderId);
            currentOrderType = 'completed';
        }
        if (!order) {
            order = data.rejected.find(o => o.id === orderId);
            currentOrderType = 'rejected';
        }
        return order;
    }

    function moveOrderToStatus(orderId, newStatus, extra = {}) {
        const fromArray = data[currentOrderType];
        if (!fromArray) return null;
        const idx = fromArray.findIndex(o => o.id === orderId);
        if (idx === -1) return null;
        const [order] = fromArray.splice(idx, 1);
        order.status = newStatus;
        Object.assign(order, extra);
        if (!data[newStatus]) {
            data[newStatus] = [];
        }
        data[newStatus].push(order);
        return order;
    }

    function openOrderDetails(orderId) {
        if (!orderDetailsModal) return;
        const order = findOrder(orderId);
        if (!order) return;
        currentOrderId = orderId;

        if (orderDetailsId) orderDetailsId.textContent = `#${order.id}`;
        if (orderNumber) orderNumber.textContent = `#${order.id}`;
        if (orderService) orderService.textContent = order.service;
        if (orderVehicle) orderVehicle.textContent = order.vehicle;
        if (orderDate) orderDate.textContent = formatDateTime(order.date);

        if (orderStatus) {
            let statusText = '';
            switch (order.status) {
                case 'new':
                    statusText = 'Новая';
                    break;
                case 'assigned':
                    statusText = 'Назначена';
                    break;
                case 'completed':
                    statusText = 'Завершена';
                    break;
                case 'rejected':
                    statusText = 'Отклонена';
                    break;
                default:
                    statusText = order.status;
            }
            orderStatus.textContent = statusText;
        }

        if (orderClient) orderClient.textContent = order.client;
        if (orderPhone) orderPhone.textContent = order.phone || '-';
        if (orderEmail) orderEmail.textContent = order.email || '-';

        orderDetailsModal.show();
    }

    function openAssignMasterModal(orderId) {
        if (!assignMasterModal) return;
        currentOrderId = orderId;
        const order = findOrder(orderId);
        if (!order) return;

        if (assignOrderIdSpan) assignOrderIdSpan.textContent = `#${orderId}`;
        if (selectedMaster) selectedMaster.value = '';
        if (assignmentNotes) assignmentNotes.value = '';

        assignMasterModal.show();
    }

    function openRejectOrderModal(orderId) {
        if (!rejectOrderModal) return;
        currentOrderId = orderId;
        const order = findOrder(orderId);
        if (!order) return;

        if (rejectOrderIdSpan) rejectOrderIdSpan.textContent = `#${orderId}`;
        if (rejectionReason) rejectionReason.value = '';
        if (rejectionDetails) rejectionDetails.value = '';

        rejectOrderModal.show();
    }

    function openRescheduleModal(orderId) {
        if (!rescheduleModal) return;
        currentOrderId = orderId;
        const order = findOrder(orderId);
        if (!order) return;

        if (rescheduleOrderIdSpan) rescheduleOrderIdSpan.textContent = `#${orderId}`;

        if (newDateInput && newTimeInput) {
            const d = new Date(order.date);
            const yyyy = d.getFullYear();
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');
            const hh = String(d.getHours()).padStart(2, '0');
            const mi = String(d.getMinutes()).padStart(2, '0');
            newDateInput.value = `${yyyy}-${mm}-${dd}`;
            newTimeInput.value = `${hh}:${mi}`;
        }

        if (rescheduleReason) rescheduleReason.value = '';

        rescheduleModal.show();
    }

    async function assignMaster() {
        if (!currentOrderId || !csrfToken || !selectedMaster) return;
        const masterId = selectedMaster.value;
        if (!masterId) {
            alert('Выберите мастера');
            return;
        }

        try {
            const response = await fetch(`/manager/orders/${currentOrderId}/assign-master`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    master_id: masterId,
                    notes: assignmentNotes ? assignmentNotes.value : null,
                }),
            });

            if (!response.ok) {
                throw new Error('Не удалось назначить мастера');
            }

            const label = selectedMaster.options[selectedMaster.selectedIndex]?.textContent?.trim() || '';
            const moved = moveOrderToStatus(currentOrderId, 'assigned', { master: label });
            if (moved) {
                renderAll();
            }
            if (assignMasterModal) {
                assignMasterModal.hide();
            }
        } catch (e) {
            console.error(e);
            alert('Ошибка при назначении мастера');
        }
    }

    async function rejectOrder() {
        if (!currentOrderId || !csrfToken || !rejectionReason) return;
        const reason = rejectionReason.value;
        if (!reason) {
            alert('Выберите причину отказа');
            return;
        }

        try {
            const response = await fetch(`/manager/orders/${currentOrderId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    reason,
                    details: rejectionDetails ? rejectionDetails.value : null,
                }),
            });

            if (!response.ok) {
                throw new Error('Не удалось отклонить заявку');
            }

            const payload = await response.json();
            const extra = {};
            if (payload.order) {
                if (payload.order.reason) extra.reason = payload.order.reason;
                if (payload.order.reasonDetails) extra.reasonDetails = payload.order.reasonDetails;
            }
            moveOrderToStatus(currentOrderId, 'rejected', extra);
            renderAll();
            if (rejectOrderModal) {
                rejectOrderModal.hide();
            }
        } catch (e) {
            console.error(e);
            alert('Ошибка при отклонении заявки');
        }
    }

    async function rescheduleOrder() {
        if (!currentOrderId || !csrfToken || !newDateInput || !newTimeInput || !rescheduleReason) return;
        if (!newDateInput.value || !newTimeInput.value) {
            alert('Укажите дату и время');
            return;
        }
        if (!rescheduleReason.value) {
            alert('Укажите причину переноса');
            return;
        }

        try {
            const response = await fetch(`/manager/orders/${currentOrderId}/reschedule`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    date: newDateInput.value,
                    time: newTimeInput.value,
                    reason: rescheduleReason.value,
                }),
            });

            if (!response.ok) {
                throw new Error('Не удалось перенести запись');
            }

            const payload = await response.json();
            const order = findOrder(currentOrderId);
            if (order && payload.order && payload.order.date) {
                order.date = payload.order.date;
            }
            renderAll();
            if (rescheduleModal) {
                rescheduleModal.hide();
            }
        } catch (e) {
            console.error(e);
            alert('Ошибка при переносе записи');
        }
    }

    document.addEventListener('click', (e) => {
        const detailsBtn = e.target.closest('.view-order-details');
        if (detailsBtn) {
            const id = parseInt(detailsBtn.dataset.orderId, 10);
            if (!Number.isNaN(id)) {
                openOrderDetails(id);
            }
        }

        const assignBtn = e.target.closest('[data-bs-target="#assignMasterModal"]');
        if (assignBtn) {
            const id = parseInt(assignBtn.dataset.orderId, 10);
            if (!Number.isNaN(id)) {
                openAssignMasterModal(id);
            }
        }

        const rejectBtn = e.target.closest('[data-bs-target="#rejectOrderModal"]');
        if (rejectBtn) {
            const id = parseInt(rejectBtn.dataset.orderId, 10);
            if (!Number.isNaN(id)) {
                openRejectOrderModal(id);
            }
        }

        const rescheduleBtn = e.target.closest('[data-bs-target="#rescheduleModal"]');
        if (rescheduleBtn) {
            const id = parseInt(rescheduleBtn.dataset.orderId, 10);
            if (!Number.isNaN(id)) {
                openRescheduleModal(id);
            }
        }
    });

    if (confirmAssignMasterBtn) {
        confirmAssignMasterBtn.addEventListener('click', assignMaster);
    }
    if (confirmRejectOrderBtn) {
        confirmRejectOrderBtn.addEventListener('click', rejectOrder);
    }
    if (confirmRescheduleBtn) {
        confirmRescheduleBtn.addEventListener('click', rescheduleOrder);
    }

    if (orderDetailsModalEl) {
        orderDetailsModalEl.addEventListener('hidden.bs.modal', () => {
            cleanupModalBackdrop();
        });
    }

    renderAll();
});

