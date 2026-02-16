import './client/common';

document.addEventListener('DOMContentLoaded', () => {
    const orders = window.masterOrdersData || [];
    const weeklyWorkload = window.masterWeeklyWorkload || {};

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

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

    const weeklyWorkloadRow = document.getElementById('weeklyWorkloadRow');

    let currentOrderId = null;

    function findOrder(id) {
        return orders.find(o => o.id === id);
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

    function renderWeeklyWorkload() {
        if (!weeklyWorkloadRow || !weeklyWorkload) return;

        const labels = {
            mon: 'заказов',
            tue: 'заказов',
            wed: 'заказов',
            thu: 'заказов',
            fri: 'заказов',
            sat: 'заказов',
            sun: 'заказов',
        };

        weeklyWorkloadRow.querySelectorAll('small[data-day]').forEach((el) => {
            const key = el.getAttribute('data-day');
            const value = Number(weeklyWorkload[key] ?? 0);
            el.textContent = `${value} ${labels[key] || 'заказов'}`;
        });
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
            const data = await resp.json();
            renderComments(data);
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
            const comment = await resp.json();
            // перезагрузим весь список, чтобы порядок был правильный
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
            // обновляем локальные данные
            const order = findOrder(currentOrderId);
            if (order && payload.order) {
                order.status = payload.order.status;
                if (typeof payload.order.total_cost !== 'undefined') {
                    order.total_cost = payload.order.total_cost;
                }
            }

            if (completeOrderModal) completeOrderModal.hide();
            // модалка деталей, если открыта, при следующем открытии покажет новый статус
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

    renderWeeklyWorkload();
});
