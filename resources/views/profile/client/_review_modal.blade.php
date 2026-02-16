@php $ordersForSelect = $orders ?? []; @endphp
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Написать отзыв</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="reviewForm">
                    <div class="mb-3">
                        <label for="reviewOrder" class="form-label">Выберите заказ</label>
                        <select class="form-select" id="reviewOrder" required>
                            <option value="">Выберите заказ</option>
                            @foreach($ordersForSelect as $order)
                                <option value="{{ $order->id }}">
                                    #{{ $order->id }} - {{ $order->service ?? '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Оценка (1-10)</label>
                        <div class="rating-10-stars" id="reviewRating">
                            @for($i = 1; $i <= 10; $i++)
                                <i class="bi bi-star" data-rating="{{ $i }}"></i>
                            @endfor
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="reviewText" class="form-label">Текст отзыва</label>
                        <textarea class="form-control" id="reviewText" rows="4" maxlength="255"></textarea>
                        <div class="form-text">Не более 255 символов</div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="reviewPrivacyPolicy" required>
                            <label class="form-check-label" for="reviewPrivacyPolicy">Я согласен на обработку персональных данных</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-success" id="saveReviewBtn">Отправить отзыв</button>
            </div>
        </div>
    </div>
</div>
