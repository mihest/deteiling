// Логика страницы Мои автомобили
import {
    vehicles,
    showMessage,
    saveVehicle,
    updateVehicleSelect,
    cleanupModalBackdrop
} from './common.js';

document.addEventListener('DOMContentLoaded', function() {
    // Загружаем данные с сервера
    if (typeof window !== 'undefined' && window.vehiclesData) {
        vehicles.length = 0;
        vehicles.push(...window.vehiclesData);
    }

    ['vehicleModal', 'serviceHistoryModal', 'deleteVehicleModal', 'avatarModal', 'newOrderModal'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('hidden.bs.modal', cleanupModalBackdrop);
    });
    if (document.getElementById('saveVehicleBtn')) document.getElementById('saveVehicleBtn').addEventListener('click', async () => {
        await saveVehicle();
        renderVehicles();
    });
    const confirmDeleteVehicleBtn = document.getElementById('confirmDeleteVehicleBtn');
    const deleteVehicleModal = document.getElementById('deleteVehicleModal');
    if (confirmDeleteVehicleBtn && deleteVehicleModal) confirmDeleteVehicleBtn.addEventListener('click', function() {
        if (window.vehicleToDelete) { deleteVehicle(window.vehicleToDelete); window.vehicleToDelete = null; }
        bootstrap.Modal.getInstance(deleteVehicleModal).hide();
    });
    if (document.getElementById('addVehicleBtn')) document.getElementById('addVehicleBtn').addEventListener('click', openAddModal);
    if (document.getElementById('addFirstVehicleBtn')) document.getElementById('addFirstVehicleBtn').addEventListener('click', openAddModal);
    renderVehicles();
});

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Добавить автомобиль';
    document.getElementById('vehicleForm').reset();
    document.getElementById('vehicleId').value = '';
    new bootstrap.Modal(document.getElementById('vehicleModal')).show();
}

function openEditModal(vehicleId) {
    const v = vehicles.find(x => x.id === vehicleId);
    if (!v) return;
    document.getElementById('modalTitle').textContent = 'Редактировать автомобиль';
    document.getElementById('vehicleId').value = v.id;
    document.getElementById('brand').value = v.brand;
    document.getElementById('model').value = v.model;
    document.getElementById('year').value = v.year;
    document.getElementById('color').value = v.color;
    document.getElementById('vin').value = v.vin || '';
    document.getElementById('licensePlate').value = v.licensePlate || '';
    new bootstrap.Modal(document.getElementById('vehicleModal')).show();
}

async function deleteVehicle(vehicleId) {
    const v = vehicles.find(x => x.id === vehicleId);
    if (!v) return;

    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = tokenMeta ? tokenMeta.getAttribute('content') : null;

    try {
        const response = await fetch(`/cars/${vehicleId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
            },
        });
        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            const msg = (data && data.message) || 'Не удалось удалить автомобиль';
            showMessage('Ошибка', msg, 'error');
            return;
        }

        const i = vehicles.findIndex(x => x.id === vehicleId);
        if (i !== -1) {
            vehicles.splice(i, 1);
        }
        showMessage('Успех', v.brand + ' ' + v.model + ' удалён', 'success');
        renderVehicles();
        updateVehicleSelect();
    } catch (e) {
        showMessage('Ошибка', 'Не удалось удалить автомобиль', 'error');
    }
}

function renderVehicles() {
    const container = document.getElementById('vehiclesContainer');
    const noMsg = document.getElementById('noVehiclesMessage');
    if (!container) return;
    container.innerHTML = '';
    if (vehicles.length === 0) {
        if (noMsg) noMsg.style.display = 'block';
        return;
    }
    if (noMsg) noMsg.style.display = 'none';
    vehicles.forEach(vehicle => {
        const lastVisit = vehicle.lastVisit || (vehicle.services && vehicle.services.length > 0 ? vehicle.services[0].date : '-');
        const card = document.createElement('div');
        card.className = 'card vehicle-card';
        const servicesHtml = vehicle.services && vehicle.services.length > 0 
            ? vehicle.services.slice(0, 2).map(s =>
                '<div class="service-item"><div class="d-flex justify-content-between align-items-start"><div><div class="fw-medium">' + (s.service || '') + '</div><small class="text-muted">' + (s.details || s.service || '') + '</small></div><div class="text-end"><div class="fw-bold text-success">' + (s.cost || '') + '</div><small class="text-muted">' + (s.date || '') + '</small></div></div></div>'
            ).join('')
            : '<p class="text-muted text-center">История отсутствует</p>';
        card.innerHTML = '<div class="card-body">' +
            '<div class="d-flex justify-content-between align-items-start mb-3">' +
            '<div><h5 class="card-title fw-bold">' + vehicle.brand + ' ' + vehicle.model + '</h5><p class="card-text text-muted mb-1">' + vehicle.year + ' год, ' + vehicle.color + '</p>' + (vehicle.licensePlate ? '<p class="card-text text-muted mb-0">Госномер: ' + vehicle.licensePlate + '</p>' : '') + '</div>' +
            '<div class="dropdown"><button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></button>' +
            '<ul class="dropdown-menu"><li><a class="dropdown-item edit-vehicle" href="#" data-id="' + vehicle.id + '"><i class="bi bi-pencil me-2"></i>Редактировать</a></li><li><a class="dropdown-item delete-vehicle" href="#" data-id="' + vehicle.id + '"><i class="bi bi-trash me-2"></i>Удалить</a></li></ul></div></div>' +
            '<div class="row text-center mb-3"><div class="col-12"><div class="fw-bold text-primary">' + lastVisit + '</div><small class="text-muted">Последний визит</small></div></div>' +
            '<div class="service-history"><h6 class="fw-semibold mb-3">История обслуживания:</h6>' +
            servicesHtml +
            (vehicle.services && vehicle.services.length > 2 ? '<div class="text-center mt-2"><button class="btn btn-sm btn-outline-primary view-full-history" data-id="' + vehicle.id + '">Показать всю историю (' + vehicle.services.length + ')</button></div>' : '') +
            '</div></div>';
        container.appendChild(card);
    });
    container.querySelectorAll('.edit-vehicle').forEach(btn => {
        btn.addEventListener('click', function(e) { e.preventDefault(); openEditModal(parseInt(this.getAttribute('data-id'), 10)); });
    });
    container.querySelectorAll('.delete-vehicle').forEach(btn => {
        btn.addEventListener('click', function(e) { e.preventDefault(); window.vehicleToDelete = parseInt(this.getAttribute('data-id'), 10); new bootstrap.Modal(document.getElementById('deleteVehicleModal')).show(); });
    });
    container.querySelectorAll('.view-full-history').forEach(btn => {
        btn.addEventListener('click', function(e) { e.preventDefault(); showServiceHistory(parseInt(this.getAttribute('data-id'), 10)); });
    });
}

function showServiceHistory(vehicleId) {
    const v = vehicles.find(x => x.id === vehicleId);
    if (!v) return;
    document.getElementById('serviceHistoryTitle').textContent = 'История обслуживания: ' + v.brand + ' ' + v.model;
    const content = document.getElementById('serviceHistoryContent');
    if (!v.services || v.services.length === 0) {
        content.innerHTML = '<p class="text-muted text-center">История отсутствует</p>';
    } else {
        content.innerHTML = v.services.map(s =>
            '<div class="service-item"><div class="d-flex justify-content-between align-items-start"><div><div class="fw-medium">' + (s.service || '') + '</div><small class="text-muted">' + (s.details || s.service || '') + '</small></div><div class="text-end"><div class="fw-bold text-success">' + (s.cost || '') + '</div><small class="text-muted">' + (s.date || '') + '</small></div></div></div>'
        ).join('');
    }
    new bootstrap.Modal(document.getElementById('serviceHistoryModal')).show();
}
