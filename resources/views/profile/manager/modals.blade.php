{{-- Модальное окно деталей заявки --}}
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Детали заявки <span id="orderDetailsId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-semibold">Информация о заявке</h6>
                        <p><strong>Номер заявки:</strong> <span id="orderNumber"></span></p>
                        <p><strong>Услуга:</strong> <span id="orderService"></span></p>
                        <p><strong>Автомобиль:</strong> <span id="orderVehicle"></span></p>
                        <p><strong>Дата:</strong> <span id="orderDate"></span></p>
                        <p><strong>Статус:</strong> <span id="orderStatus"></span></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-semibold">Информация о клиенте</h6>
                        <p><strong>Клиент:</strong> <span id="orderClient"></span></p>
                        <p><strong>Телефон:</strong> <span id="orderPhone"></span></p>
                        <p><strong>Email:</strong> <span id="orderEmail"></span></p>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#rescheduleModal" id="rescheduleBtn">
                        <i class="bi bi-calendar-event me-1"></i>Перенести запись
                    </button>
                    <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#assignMasterModal" id="assignMasterBtn">
                        <i class="bi bi-person-check me-1"></i>Назначить мастера
                    </button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectOrderModal" id="rejectOrderBtn">
                        <i class="bi bi-x-circle me-1"></i>Отклонить заявку
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

{{-- Модальное окно назначения мастера --}}
<div class="modal fade" id="assignMasterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Назначение мастера на заявку <span id="assignOrderId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="assignMasterForm">
                    <div class="mb-3">
                        <label for="selectedMaster" class="form-label">Выберите мастера</label>
                        <select class="form-select" id="selectedMaster" required>
                            <option value="">Выберите мастера</option>
                            @isset($workers)
                                @foreach($workers as $worker)
                                    @php
                                        $user = $worker->user;
                                        $name = $user ? trim(($user->last_name ?? '').' '.($user->first_name ?? '')) : 'Мастер #'.$worker->id;
                                    @endphp
                                    <option value="{{ $worker->id }}">{{ $name }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="assignmentNotes" class="form-label">Примечания для мастера (необязательно)</label>
                        <textarea class="form-control" id="assignmentNotes" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="confirmAssignMasterBtn">Назначить мастера</button>
            </div>
        </div>
    </div>
</div>

{{-- Модальное окно отклонения заявки --}}
<div class="modal fade" id="rejectOrderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Отклонение заявки <span id="rejectOrderId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Вы уверены, что хотите отклонить эту заявку? Клиент будет уведомлен об отказе.</p>
                <div class="mb-3">
                    <label for="rejectionReason" class="form-label">Причина отказа (обязательно)</label>
                    <select class="form-select" id="rejectionReason" required>
                        <option value="">Выберите причину</option>
                        <option value="no_masters">Нет доступных мастеров на указанную дату</option>
                        <option value="no_equipment">Отсутствует необходимое оборудование</option>
                        <option value="no_materials">Отсутствуют необходимые материалы</option>
                        <option value="technical_reasons">Технические причины</option>
                        <option value="other">Другая причина</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="rejectionDetails" class="form-label">Дополнительные детали (необязательно)</label>
                    <textarea class="form-control" id="rejectionDetails" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-danger" id="confirmRejectOrderBtn">Отклонить заявку</button>
            </div>
        </div>
    </div>
</div>

{{-- Модальное окно переноса записи --}}
<div class="modal fade" id="rescheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Перенос записи <span id="rescheduleOrderId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rescheduleForm">
                    <div class="mb-3">
                        <label for="newDate" class="form-label">Новая дата</label>
                        <input type="date" class="form-control" id="newDate" required>
                    </div>
                    <div class="mb-3">
                        <label for="newTime" class="form-label">Новое время</label>
                        <select class="form-select" id="newTime" required>
                            <option value="">Выберите время</option>
                            <option value="09:00">09:00</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="15:00">15:00</option>
                            <option value="16:00">16:00</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="rescheduleReason" class="form-label">Причина переноса (обязательно)</label>
                        <textarea class="form-control" id="rescheduleReason" rows="3" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="confirmRescheduleBtn">Перенести запись</button>
            </div>
        </div>
    </div>
</div>

{{-- Модальное окно загрузки документов --}}
<div class="modal fade" id="uploadDocumentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Загрузка документов для заявки <span id="uploadOrderId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="uploadDocumentForm">
                    <div class="mb-3">
                        <label for="documentType" class="form-label">Тип документа</label>
                        <select class="form-select" id="documentType" required>
                            <option value="">Выберите тип документа</option>
                            <option value="contract">Договор оказания услуг</option>
                            <option value="act">Акт выполненных работ</option>
                            <option value="receipt">Чек об оплате</option>
                            <option value="warranty">Гарантийный талон</option>
                            <option value="other">Другой документ</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="documentFile" class="form-label">Файл документа</label>
                        <input class="form-control" type="file" id="documentFile" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                    </div>
                    <div class="mb-3">
                        <label for="documentNotes" class="form-label">Примечания (необязательно)</label>
                        <textarea class="form-control" id="documentNotes" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="confirmUploadDocumentBtn">Загрузить документ</button>
            </div>
        </div>
    </div>
</div>

{{-- Модальное окно добавления события в расписание --}}
<div class="modal fade" id="addEventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Добавить событие в расписание</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm">
                    <div class="mb-3">
                        <label for="eventMaster" class="form-label">Мастер</label>
                        <select class="form-select" id="eventMaster" required>
                            <option value="">Выберите мастера</option>
                            <option value="1">Петр Сергеев</option>
                            <option value="2">Алексей Иванов</option>
                            <option value="3">Дмитрий Петров</option>
                            <option value="4">Михаил Сидоров</option>
                            <option value="all">Все мастера</option>
                        </select>
                    </div>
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
                            <option value="holiday">Праздничный день</option>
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

