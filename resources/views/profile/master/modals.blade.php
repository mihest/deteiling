{{-- Модальное окно деталей заказа --}}
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Детали заказа <span id="orderDetailsId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-semibold">Информация о заказе</h6>
                        <p><strong>Номер заказа:</strong> <span id="orderNumber"></span></p>
                        <p><strong>Услуга:</strong> <span id="orderService"></span></p>
                        <p><strong>Автомобиль:</strong> <span id="orderVehicle"></span></p>
                        <p><strong>Дата:</strong> <span id="orderDate"></span></p>
                        <p><strong>Итоговая цена:</strong> <span id="orderTotal"></span></p>
                        <p><strong>Статус:</strong> <span id="orderStatus"></span></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-semibold">Информация о клиенте</h6>
                        <p><strong>Клиент:</strong> <span id="orderClient"></span></p>
                        <p><strong>Телефон:</strong> <span id="orderPhone"></span></p>
                        <p><strong>Email:</strong> <span id="orderEmail"></span></p>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-semibold">Комментарии по заказу</h6>
                    <div id="orderComments">
                        <!-- Комментарии будут загружены динамически -->
                    </div>
                    <form id="addCommentForm" class="mt-3">
                        <div class="mb-3">
                            <label for="newComment" class="form-label">Добавить комментарий</label>
                            <textarea class="form-control" id="newComment" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Добавить комментарий</button>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

{{-- Модальное окно завершения заказа --}}
<div class="modal fade" id="completeOrderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Завершение заказа <span id="completeOrderId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Вы уверены, что хотите отметить заказ как выполненный и перевести его в статус "Завершён"?</p>
                <div class="mb-3">
                    <label for="completeOrderTotal" class="form-label">Итоговая цена (₽)</label>
                    <input type="number" min="0" step="1" class="form-control" id="completeOrderTotal">
                </div>
                <div class="mb-3">
                    <label for="completionNotes" class="form-label">Примечания по выполнению (необязательно)</label>
                    <textarea class="form-control" id="completionNotes" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="confirmCompleteOrderBtn">Завершить заказ</button>
            </div>
        </div>
    </div>
</div>

{{-- Модальное окно добавления события --}}
<div class="modal fade" id="addEventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Добавить событие</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm">
                    <div class="mb-3">
                        <label for="eventTitle" class="form-label">Название события</label>
                        <input type="text" class="form-control" id="eventTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="eventType" class="form-label">Тип события</label>
                        <select class="form-select" id="eventType" required>
                            <option value="">Выберите тип</option>
                            <option value="vacation">Отпуск</option>
                            <option value="sick">Больничный</option>
                            <option value="training">Обучение</option>
                            <option value="meeting">Совещание</option>
                            <option value="other">Другое</option>
                        </select>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="eventStart" class="form-label">Начало</label>
                            <input type="datetime-local" class="form-control" id="eventStart" required>
                        </div>
                        <div class="col-md-6">
                            <label for="eventEnd" class="form-label">Окончание</label>
                            <input type="datetime-local" class="form-control" id="eventEnd" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="eventDescription" class="form-label">Описание (необязательно)</label>
                        <textarea class="form-control" id="eventDescription" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveEventBtn">Сохранить</button>
            </div>
        </div>
    </div>
</div>

