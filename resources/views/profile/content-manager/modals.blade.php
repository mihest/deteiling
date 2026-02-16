{{-- Добавить новость --}}
<div class="modal fade" id="addNewsModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Добавить новость</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addNewsForm">
                    <div class="mb-3">
                        <label for="newsTitle" class="form-label">Заголовок новости</label>
                        <input type="text" class="form-control" id="newsTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="newsImage" class="form-label">Изображение для новости</label>
                        <input class="form-control" type="file" id="newsImage" accept="image/*">
                        <div class="form-text">Рекомендуемый размер: 800x400 пикселей</div>
                    </div>
                    <div class="mb-3">
                        <label for="newsContent" class="form-label">Текст новости</label>
                        <textarea id="newsContent" class="form-control" rows="6"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="newsStatus" class="form-label">Статус</label>
                        <select class="form-select" id="newsStatus">
                            <option value="published">Опубликовать сразу</option>
                            <option value="draft">Сохранить как черновик</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveNewsBtn">Сохранить новость</button>
            </div>
        </div>
    </div>
</div>

{{-- Редактировать новость --}}
<div class="modal fade" id="editNewsModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Редактировать новость</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editNewsForm">
                    <div class="mb-3">
                        <label for="editNewsTitle" class="form-label">Заголовок новости</label>
                        <input type="text" class="form-control" id="editNewsTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="editNewsImage" class="form-label">Изображение для новости</label>
                        <input class="form-control" type="file" id="editNewsImage" accept="image/*">
                        <div class="form-text">Рекомендуемый размер: 800x400 пикселей</div>
                        <div class="image-preview mt-2" id="editNewsImagePreview"></div>
                    </div>
                    <div class="mb-3">
                        <label for="editNewsContent" class="form-label">Текст новости</label>
                        <textarea id="editNewsContent" class="form-control" rows="6"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editNewsStatus" class="form-label">Статус</label>
                        <select class="form-select" id="editNewsStatus">
                            <option value="published">Опубликовано</option>
                            <option value="draft">Черновик</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="updateNewsBtn">Обновить новость</button>
            </div>
        </div>
    </div>
</div>

{{-- Добавить работу в портфолио --}}
<div class="modal fade" id="addPortfolioModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Добавить работу в портфолио</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addPortfolioForm">
                    <div class="mb-3">
                        <label for="portfolioTitle" class="form-label">Название работы</label>
                        <input type="text" class="form-control" id="portfolioTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="portfolioService" class="form-label">Услуга</label>
                        <select class="form-select" id="portfolioService" required>
                            <option value="">Выберите услугу</option>
                            <option value="ceramic">Керамическое покрытие</option>
                            <option value="polishing">Полировка кузова</option>
                            <option value="cleaning">Химчистка салона</option>
                            <option value="protection">Защита стекол</option>
                            <option value="film">Антигравийная пленка</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="portfolioDescription" class="form-label">Описание работы</label>
                        <textarea class="form-control" id="portfolioDescription" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="portfolioImages" class="form-label">Фотографии работы</label>
                        <input class="form-control" type="file" id="portfolioImages" multiple accept="image/*">
                        <div class="form-text">Можно загрузить несколько фотографий</div>
                    </div>
                    <div class="upload-preview" id="portfolioImagesPreview"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="savePortfolioBtn">Сохранить работу</button>
            </div>
        </div>
    </div>
</div>

{{-- Отклонение отзыва --}}
<div class="modal fade" id="rejectReviewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Отклонение отзыва</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Укажите причину отклонения. Клиент будет уведомлен.</p>
                <div class="mb-3">
                    <label for="rejectionReason" class="form-label">Причина отклонения</label>
                    <select class="form-select" id="rejectionReason" required>
                        <option value="">Выберите причину</option>
                        <option value="inappropriate_language">Некорректные выражения</option>
                        <option value="false_information">Недостоверная информация</option>
                        <option value="advertising">Рекламный характер</option>
                        <option value="spam">Спам</option>
                        <option value="other">Другая причина</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="rejectionMessage" class="form-label">Сообщение для клиента (необязательно)</label>
                    <textarea class="form-control" id="rejectionMessage" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-danger" id="confirmRejectReviewBtn">Отклонить отзыв</button>
            </div>
        </div>
    </div>
</div>

{{-- Добавить услугу --}}
<div class="modal fade" id="addServiceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Добавить услугу</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addServiceForm">
                    <div class="mb-3">
                        <label for="serviceName" class="form-label">Название услуги</label>
                        <input type="text" class="form-control" id="serviceName" required>
                    </div>
                    <div class="mb-3">
                        <label for="serviceDescription" class="form-label">Описание услуги</label>
                        <textarea class="form-control" id="serviceDescription" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="servicePrice" class="form-label">Цена</label>
                        <input type="number" class="form-control" id="servicePrice" required>
                    </div>
                    <div class="mb-3">
                        <label for="serviceDuration" class="form-label">Продолжительность</label>
                        <input type="text" class="form-control" id="serviceDuration" placeholder="Например: 2-3 дня" required>
                    </div>
                    <div class="mb-3">
                        <label for="serviceImage" class="form-label">Изображение для услуги</label>
                        <input class="form-control" type="file" id="serviceImage" accept="image/*">
                    </div>
                    <div class="mb-3 form-check">
                        <input class="form-check-input" type="checkbox" id="serviceActive" checked>
                        <label class="form-check-label" for="serviceActive">Активная услуга (отображается на сайте)</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveServiceBtn">Сохранить услугу</button>
            </div>
        </div>
    </div>
</div>

{{-- Редактировать услугу --}}
<div class="modal fade" id="editServiceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Редактировать услугу</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editServiceForm">
                    <div class="mb-3">
                        <label for="editServiceName" class="form-label">Название услуги</label>
                        <input type="text" class="form-control" id="editServiceName" required>
                    </div>
                    <div class="mb-3">
                        <label for="editServiceDescription" class="form-label">Описание услуги</label>
                        <textarea class="form-control" id="editServiceDescription" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editServicePrice" class="form-label">Цена</label>
                        <input type="number" class="form-control" id="editServicePrice" required>
                    </div>
                    <div class="mb-3">
                        <label for="editServiceDuration" class="form-label">Продолжительность</label>
                        <input type="text" class="form-control" id="editServiceDuration" required>
                    </div>
                    <div class="mb-3">
                        <label for="editServiceImage" class="form-label">Изображение для услуги</label>
                        <input class="form-control" type="file" id="editServiceImage" accept="image/*">
                        <div class="image-preview mt-2" id="editServiceImagePreview"></div>
                    </div>
                    <div class="mb-3 form-check">
                        <input class="form-check-input" type="checkbox" id="editServiceActive">
                        <label class="form-check-label" for="editServiceActive">Активная услуга</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="updateServiceBtn">Обновить услугу</button>
            </div>
        </div>
    </div>
</div>

{{-- Настройка карты --}}
<div class="modal fade" id="mapSettingsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Настройка карты</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="mapSettingsForm">
                    <div class="mb-3">
                        <label for="mapAddress" class="form-label">Адрес для карты</label>
                        <input type="text" class="form-control" id="mapAddress" value="г. Москва, ул. Примерная, д. 123" required>
                    </div>
                    <div class="mb-3">
                        <label for="mapCoordinates" class="form-label">Координаты (широта, долгота)</label>
                        <input type="text" class="form-control" id="mapCoordinates" value="55.7558, 37.6173" required>
                        <div class="form-text">Формат: широта, долгота</div>
                    </div>
                    <div class="mb-3">
                        <label for="mapZoom" class="form-label">Масштаб карты</label>
                        <input type="range" class="form-range" id="mapZoom" min="10" max="20" value="15">
                        <div class="form-text">Текущее значение: <span id="mapZoomValue">15</span></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveMapSettingsBtn">Сохранить настройки</button>
            </div>
        </div>
    </div>
</div>

{{-- Добавить преимущество --}}
<div class="modal fade" id="addAdvantageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Добавить преимущество</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addAdvantageForm">
                    <div class="mb-3">
                        <label for="advantageTitle" class="form-label">Заголовок преимущества</label>
                        <input type="text" class="form-control" id="advantageTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="advantageDescription" class="form-label">Описание преимущества</label>
                        <textarea class="form-control" id="advantageDescription" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="advantageIcon" class="form-label">Иконка</label>
                        <select class="form-select" id="advantageIcon" required>
                            <option value="">Выберите иконку</option>
                            <option value="bi-award">Награда</option>
                            <option value="bi-clock">Время</option>
                            <option value="bi-shield-check">Гарантия</option>
                            <option value="bi-star">Качество</option>
                            <option value="bi-people">Команда</option>
                            <option value="bi-tools">Оборудование</option>
                            <option value="bi-gem">Премиум</option>
                            <option value="bi-truck">Доставка</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveAdvantageBtn">Сохранить преимущество</button>
            </div>
        </div>
    </div>
</div>

{{-- Редактировать преимущество --}}
<div class="modal fade" id="editAdvantageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Редактировать преимущество</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editAdvantageForm">
                    <div class="mb-3">
                        <label for="editAdvantageTitle" class="form-label">Заголовок преимущества</label>
                        <input type="text" class="form-control" id="editAdvantageTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="editAdvantageDescription" class="form-label">Описание преимущества</label>
                        <textarea class="form-control" id="editAdvantageDescription" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editAdvantageIcon" class="form-label">Иконка</label>
                        <select class="form-select" id="editAdvantageIcon" required>
                            <option value="">Выберите иконку</option>
                            <option value="bi-award">Награда</option>
                            <option value="bi-clock">Время</option>
                            <option value="bi-shield-check">Гарантия</option>
                            <option value="bi-star">Качество</option>
                            <option value="bi-people">Команда</option>
                            <option value="bi-tools">Оборудование</option>
                            <option value="bi-gem">Премиум</option>
                            <option value="bi-truck">Доставка</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="updateAdvantageBtn">Обновить преимущество</button>
            </div>
        </div>
    </div>
</div>
