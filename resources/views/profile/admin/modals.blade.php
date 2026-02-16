{{-- Модальное окно сообщений (как на других страницах) --}}
<div class="modal fade" id="adminMessageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="adminMessageModalTitle">Сообщение</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="adminMessageModalBody" class="mb-0" style="white-space: pre-line;"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="adminMessageModalBtn" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

{{-- Модальное окно добавления/редактирования сотрудника (из макета Системный администратор_Личный кабинет/index_3.html) --}}
<div class="modal fade" id="employeeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="employeeModalTitle">Добавить сотрудника</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="employeeForm">
                    <input type="hidden" id="employeeId">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="lastName" class="form-label">Фамилия</label>
                            <input type="text" class="form-control" id="lastName" required>
                        </div>
                        <div class="col-md-4">
                            <label for="firstName" class="form-label">Имя</label>
                            <input type="text" class="form-control" id="firstName" required>
                        </div>
                        <div class="col-md-4">
                            <label for="middleName" class="form-label">Отчество</label>
                            <input type="text" class="form-control" id="middleName">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="employeeEmail" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="employeeEmail" required>
                        </div>
                        <div class="col-md-6">
                            <label for="employeeTel" class="form-label">Телефон <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="employeeTel" placeholder="+7 (999) 123-45-67" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="birthDate" class="form-label">Дата рождения</label>
                            <input type="date" class="form-control" id="birthDate">
                        </div>
                        <div class="col-md-6">
                            <label for="position" class="form-label">Должность <span class="text-danger">*</span></label>
                            <select class="form-select" id="position" required>
                                <option value="">Выберите должность</option>
                                <option value="master">Мастер</option>
                                <option value="manager">Менеджер по заявкам</option>
                                <option value="content_manager">Менеджер по контенту</option>
                                <option value="admin">Системный администратор</option>
                            </select>
                        </div>
                    </div>
                    <div id="masterFields" style="display: none;">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="experience" class="form-label">Опыт работы (лет)</label>
                                <input type="number" class="form-control" id="experience" min="0" max="50">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Специализация</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="specialization1" value="Полировка">
                                    <label class="form-check-label" for="specialization1">Полировка</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="specialization2" value="Химчистка">
                                    <label class="form-check-label" for="specialization2">Химчистка</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="specialization3" value="Керамическое покрытие">
                                    <label class="form-check-label" for="specialization3">Керамическое покрытие</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="specialization4" value="Защита стекол">
                                    <label class="form-check-label" for="specialization4">Защита стекол</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveEmployeeBtn">Сохранить</button>
            </div>
        </div>
    </div>
</div>
