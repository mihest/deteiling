import './client/common';

document.addEventListener('DOMContentLoaded', () => {
    const data = window.masterOrdersData || { active: [], completed: [] };
    const activeOrders = Array.isArray(data.active) ? data.active : [];
    const completedOrders = Array.isArray(data.completed) ? data.completed : [];

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    const activeContainer = document.getElementById('activeOrdersContainer');
    const completedContainer = document.getElementById('completedOrdersContainer');

    const orderDetailsModalEl = document.getElementById('orderDetailsModal');
    const orderDetailsModal = orderDetailsModalEl ? new bootstrap.Modal(orderDetailsModalEl) : null;

    const orderDetailsId = document.getElementById('orderDetailsId');
    const orderNumber = document.getElementById('orderNumber');
    const orderService = document.getElementById('orderService');
    const orderVehicle = document.getElementById('orderVehicle');
    const orderDate = document.getElementById('orderDate');
    const orderStatus = document.getElementById('orderStatus');
    const orderTotal = document.getElementById('orderTotal');
    const orderClient = document.getElementById('orderClient');
    const orderPhone = document.getElementById('orderPhone');
    const orderEmail = document.getElementById('orderEmail');
    const orderComments = document.getElementById('orderComments');
    const addCommentForm = document.getElementById('addCommentForm');

    const completeOrderModalEl = document.getElementById('completeOrderModal');
    const completeOrderModal = completeOrderModalEl ? new bootstrap.Modal(completeOrderModalEl) : null;
    const completeOrderIdSpan = document.getElementById('completeOrderId');
    const completeOrderTotal = document.getElementById('completeOrderTotal');
    const completionNotes = document.getElementById('completionNotes');
    const confirmCompleteOrderBtn = document.getElementById('confirmCompleteOrderBtn');

    let currentOrderId = null;

    function getAllOrders() {
        return [...activeOrders, ...completedOrders];
    }

    function findOrder(id) {
        return getAllOrders().find(o => o.id === id);
    }

    function formatDateTime(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        if (Number.isNaN(d.getTime())) {
            return dateStr;
        }
        return d.toLocaleString('ru-RU', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    }

    function mapStatus(status) {
        switch (status) {
            case 'В работе':
                return 'В работе';
            case 'Ожидает':
                return 'Ожидает';
            case 'Завершен':
            case 'Завершена':
                return 'Завершен';
            case 'Отменен':
            case 'Отменена':
                return 'Отменен';
            default:
                return status || 'Неизвестно';
        }
    }

    function getStatusBadgeClass(status) {
        const normalized = mapStatus(status);
        switch (normalized) {
            case 'В работе':
            case 'Ожидает':
                return 'bg-success';
            case 'Завершен':
                return 'bg-secondary';
            case 'Отменен':
                return 'bg-danger';
            default:
                return 'bg-secondary';
        }
    }

    function renderOrders(list, container, isActive) {
        if (!container) return;

        container.innerHTML = '';

        if (!list || list.length === 0) {
            container.innerHTML = `
                <div class="text-center text-muted py-4">
                    ${isActive ? 'Нет активных заказов' : 'Нет завершенных заказов'}
                </div>
            `;
            return;
        }

        list.forEach((order) => {
            const card = document.createElement('div');
            card.className = 'card order-card';
            card.innerHTML = `
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold mb-1">${order.client || 'Клиент не указан'}</div>
                        <div class="text-muted small">
                            ${order.vehicle || 'Авто не указано'} • ${order.service || 'Услуга не указана'}
                        </div>
                        <div class="text-muted small">
                            ${formatDateTime(order.date)}
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="mb-2">
                            <span class="badge ${getStatusBadgeClass(order.status)} status-badge">${mapStatus(order.status)}</span>
                        </div>
                        <button class="btn btn-sm btn-outline-primary me-1"
                            data-bs-toggle="modal"
                            data-bs-target="#orderDetailsModal"
                            data-order-id="${order.id}">
                            <i class="bi bi-eye"></i>
                        </button>
                        ${isActive ? `
                        <button class="btn btn-sm btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#completeOrderModal"
                            data-order-id="${order.id}">
                            <i class="bi bi-check-lg"></i>
                        </button>` : ''}
                    </div>
                </div>
            `;
            container.appendChild(card);
        });
    }

    function renderAllLists() {
        renderOrders(activeOrders, activeContainer, true);
        renderOrders(completedOrders, completedContainer, false);
    }

    function renderComments(comments) {
        if (!orderComments) return;

        orderComments.innerHTML = '';

        if (!comments || comments.length === 0) {
            orderComments.innerHTML = '<p class="text-muted">Комментариев пока нет</p>';
            return;
        }

        comments.forEach((comment) => {
            const wrap = document.createElement('div');
            wrap.className = 'comment-item';
            wrap.innerHTML = `
                <div class="comment-header">
                    <span class="comment-author">${comment.author}</span>
                    <span class="comment-date">${formatDateTime(comment.created_at)}</span>
                </div>
                <p class="comment-text">${comment.text}</p>
            `;
            orderComments.appendChild(wrap);
        });
    }

    async function loadComments(orderId) {
        if (!orderComments) return;
        orderComments.innerHTML = '<p class="text-muted">Загрузка комментариев...</p>';

        try {
            const resp = await fetch(`/master/orders/${orderId}/comments`, {
                headers: { 'Accept': 'application/json' },
            });
            if (!resp.ok) {
                throw new Error('Не удалось загрузить комментарии');
            }
            const dataResp = await resp.json();
            renderComments(dataResp);
        } catch (e) {
            console.error(e);
            orderComments.innerHTML = '<p class="text-danger">Ошибка загрузки комментариев</p>';
        }
    }

    async function submitComment(e) {
        e.preventDefault();
        if (!csrfToken || !currentOrderId) return;
        const textarea = document.getElementById('newComment');
        if (!textarea) return;
        const text = textarea.value.trim();
        if (!text) {
            alert('Введите текст комментария');
            return;
        }

        try {
            const resp = await fetch(`/master/orders/${currentOrderId}/comments`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ text }),
            });
            if (!resp.ok) {
                throw new Error('Не удалось сохранить комментарий');
            }
            await loadComments(currentOrderId);
            textarea.value = '';
        } catch (err) {
            console.error(err);
            alert('Ошибка при сохранении комментария');
        }
    }

    async function openOrderDetails(orderId) {
        if (!orderDetailsModal) return;
        const order = findOrder(orderId);
        if (!order) return;
        currentOrderId = orderId;

        if (orderDetailsId) orderDetailsId.textContent = `#${order.id}`;
        if (orderNumber) orderNumber.textContent = `#${order.id}`;
        if (orderService) orderService.textContent = order.service || '';
        if (orderVehicle) orderVehicle.textContent = order.vehicle || '';
        if (orderDate) orderDate.textContent = formatDateTime(order.date);
        if (orderStatus) orderStatus.textContent = mapStatus(order.status);
        if (orderTotal) orderTotal.textContent = (order.total_cost ?? 0).toLocaleString('ru-RU') + ' ₽';
        if (orderClient) orderClient.textContent = order.client || '';
        if (orderPhone) orderPhone.textContent = order.phone || '-';
        if (orderEmail) orderEmail.textContent = order.email || '-';

        await loadComments(orderId);

        orderDetailsModal.show();
    }

    function openCompleteOrderModal(orderId) {
        if (!completeOrderModal) return;
        const order = findOrder(orderId);
        if (!order) return;
        currentOrderId = orderId;

        if (completeOrderIdSpan) completeOrderIdSpan.textContent = `#${orderId}`;
        if (completeOrderTotal) {
            completeOrderTotal.value = order.total_cost ?? '';
        }
        if (completionNotes) completionNotes.value = '';

        completeOrderModal.show();
    }

    async function completeOrder() {
        if (!csrfToken || !currentOrderId) return;
        const notes = completionNotes ? completionNotes.value.trim() : '';
        const priceRaw = completeOrderTotal ? completeOrderTotal.value : '';
        const price = priceRaw === '' ? null : Number(priceRaw);

        if (price === null || Number.isNaN(price) || price < 0) {
            alert('Укажите корректную итоговую цену');
            return;
        }

        try {
            const resp = await fetch(`/master/orders/${currentOrderId}/complete`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ notes, price }),
            });

            if (!resp.ok) {
                throw new Error('Не удалось завершить заказ');
            }

            const payload = await resp.json();

            // обновим локальные массивы (переместим заказ из active в completed)
            const idxActive = activeOrders.findIndex(o => o.id === currentOrderId);
            let updatedOrder = null;
            if (idxActive !== -1) {
                updatedOrder = activeOrders[idxActive];
                activeOrders.splice(idxActive, 1);
            } else {
                const idxCompleted = completedOrders.findIndex(o => o.id === currentOrderId);
                if (idxCompleted !== -1) {
                    updatedOrder = completedOrders[idxCompleted];
                }
            }

            if (updatedOrder && payload.order) {
                updatedOrder.status = payload.order.status;
                if (typeof payload.order.total_cost !== 'undefined') {
                    updatedOrder.total_cost = payload.order.total_cost;
                }

                // если заказ был активным, переносим в список завершенных
                const alreadyInCompleted = completedOrders.some(o => o.id === updatedOrder.id);
                if (!alreadyInCompleted) {
                    completedOrders.push(updatedOrder);
                }
            }

            renderAllLists();

            if (completeOrderModal) completeOrderModal.hide();
        } catch (e) {
            console.error(e);
            alert('Ошибка при завершении заказа');
        }
    }

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-bs-target="#orderDetailsModal"]');
        if (btn) {
            const id = parseInt(btn.dataset.orderId, 10);
            if (!Number.isNaN(id)) {
                openOrderDetails(id);
            }
        }

        const completeBtn = e.target.closest('[data-bs-target="#completeOrderModal"]');
        if (completeBtn) {
            const id = parseInt(completeBtn.dataset.orderId, 10);
            if (!Number.isNaN(id)) {
                openCompleteOrderModal(id);
            }
        }
    });

    if (addCommentForm) {
        addCommentForm.addEventListener('submit', submitComment);
    }

    if (confirmCompleteOrderBtn) {
        confirmCompleteOrderBtn.addEventListener('click', completeOrder);
    }

    renderAllLists();
});

