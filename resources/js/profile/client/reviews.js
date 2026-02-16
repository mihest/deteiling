// Логика страницы Мои отзывы
import { showMessage } from './common.js';

let selectedRating = 0;

document.addEventListener('DOMContentLoaded', function() {
    const reviewRating = document.getElementById('reviewRating');
    if (reviewRating) reviewRating.querySelectorAll('i').forEach(star => {
        star.addEventListener('click', function() { setRating(parseInt(this.getAttribute('data-rating'), 10)); });
    });
    if (document.getElementById('saveReviewBtn')) document.getElementById('saveReviewBtn').addEventListener('click', saveReview);
    document.querySelectorAll('[data-bs-target="#fullReviewModal"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const fullText = this.getAttribute('data-full-text') || 'Текст отзыва не найден';
            const fullReviewContent = document.getElementById('fullReviewContent');
            if (fullReviewContent) fullReviewContent.innerHTML = `<p>${fullText}</p>`;
        });
    });
});

function setRating(rating) {
    selectedRating = rating;
    const stars = document.getElementById('reviewRating');
    if (!stars) return;
    stars.querySelectorAll('i').forEach((star, index) => {
        if (index < rating) { star.classList.remove('bi-star'); star.classList.add('bi-star-fill'); }
        else { star.classList.remove('bi-star-fill'); star.classList.add('bi-star'); }
    });
}

async function saveReview() {
    const orderEl = document.getElementById('reviewOrder');
    const order = orderEl && orderEl.value;
    const textEl = document.getElementById('reviewText');
    const text = textEl && textEl.value ? textEl.value.trim() : '';
    const privacyPolicy = document.getElementById('reviewPrivacyPolicy') && document.getElementById('reviewPrivacyPolicy').checked;

    if (!order || selectedRating === 0) {
        showMessage('Ошибка', 'Выберите заказ и поставьте оценку', 'error');
        return;
    }
    if (!text) {
        showMessage('Ошибка', 'Введите текст отзыва', 'error');
        return;
    }
    if (!privacyPolicy) {
        showMessage('Ошибка', 'Необходимо согласие на обработку персональных данных', 'error');
        return;
    }

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    try {
        const res = await fetch('/reviews', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
            },
            body: JSON.stringify({ order_id: parseInt(order, 10), text, rating: selectedRating }),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            showMessage('Ошибка', data.message || 'Не удалось отправить отзыв', 'error');
            return;
        }
        const reviewModalEl = document.getElementById('reviewModal');
        if (reviewModalEl) {
            const inst = bootstrap.Modal.getInstance(reviewModalEl);
            if (inst) inst.hide();
        }
        document.getElementById('reviewForm').reset();
        setRating(0);
        if (textEl) textEl.value = '';
        showMessage('Успех', data.message || 'Отзыв отправлен на модерацию', 'success', function () {
            window.location.reload();
        });
    } catch (e) {
        showMessage('Ошибка', 'Не удалось отправить отзыв', 'error');
    }
}
