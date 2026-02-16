// Логика страницы Бонусы и скидки
import { bonusHistory, updateVehicleSelect, showMessage } from './common.js';

document.addEventListener('DOMContentLoaded', function() {
    // Загружаем данные с сервера
    if (typeof window !== 'undefined' && window.bonusHistoriesData) {
        bonusHistory.length = 0;
        bonusHistory.push(...window.bonusHistoriesData);
    }

    // Обновляем баланс на странице
    if (typeof window !== 'undefined' && window.bonusBalance !== undefined) {
        const balanceEl = document.getElementById('bonusBalance');
        const balanceTextEl = document.getElementById('bonusBalanceText');
        const balanceRubEl = document.getElementById('bonusBalanceRub');
        const balanceFormatted = window.bonusBalance.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
        if (balanceEl) balanceEl.textContent = balanceFormatted + ' баллов';
        if (balanceTextEl) balanceTextEl.textContent = balanceFormatted;
        if (balanceRubEl) balanceRubEl.textContent = balanceFormatted;
    }

    updateVehicleSelect();
    const bonusHistoryTable = document.getElementById('bonusHistoryTable');
    if (bonusHistoryTable) {
        bonusHistoryTable.innerHTML = '';
        if (bonusHistory.length === 0) {
            bonusHistoryTable.innerHTML = '<tr><td colspan="5" class="text-center text-muted">История бонусов пуста</td></tr>';
        } else {
            bonusHistory.slice(0, 3).forEach(record => {
                const row = document.createElement('tr');
                row.innerHTML = '<td>' + record.date + '</td><td>' + record.order + '</td><td class="text-success fw-semibold">' + (record.accrued > 0 ? '+' + record.accrued : '') + '</td><td class="text-danger fw-semibold">' + (record.spent > 0 ? '-' + record.spent : '') + '</td><td class="fw-semibold">' + record.balance + '</td>';
                bonusHistoryTable.appendChild(row);
            });
        }
    }
    if (document.getElementById('viewFullBonusHistoryBtn')) document.getElementById('viewFullBonusHistoryBtn').addEventListener('click', function() {
        renderFullBonusHistory();
        new bootstrap.Modal(document.getElementById('bonusHistoryModal')).show();
    });
    const bonusPeriod = document.getElementById('bonusPeriod');
    const customStart = document.getElementById('customDateStartContainer');
    const customEnd = document.getElementById('customDateEndContainer');
    if (bonusPeriod) bonusPeriod.addEventListener('change', function() {
        if (this.value === 'custom') { if (customStart) customStart.style.display = 'block'; if (customEnd) customEnd.style.display = 'block'; }
        else { if (customStart) customStart.style.display = 'none'; if (customEnd) customEnd.style.display = 'none'; }
        renderFullBonusHistory();
    });
    if (document.getElementById('customDateStart')) document.getElementById('customDateStart').addEventListener('change', renderFullBonusHistory);
    if (document.getElementById('customDateEnd')) document.getElementById('customDateEnd').addEventListener('change', renderFullBonusHistory);
    if (document.getElementById('exportBonusExcelBtn')) document.getElementById('exportBonusExcelBtn').addEventListener('click', () => showMessage('Экспорт', 'История бонусов экспортирована в Excel', 'success'));
    if (document.getElementById('exportBonusPdfBtn')) document.getElementById('exportBonusPdfBtn').addEventListener('click', () => showMessage('Экспорт', 'История бонусов экспортирована в PDF', 'success'));
    if (document.getElementById('copyReferralLinkBtn')) document.getElementById('copyReferralLinkBtn').addEventListener('click', function() {
        document.getElementById('referralLink').select();
        document.execCommand('copy');
        showMessage('Скопировано', 'Реферальная ссылка скопирована', 'success');
    });
});

function renderFullBonusHistory() {
    const tbody = document.getElementById('fullBonusHistoryTable');
    if (!tbody) return;
    tbody.innerHTML = '';
    const period = document.getElementById('bonusPeriod') && document.getElementById('bonusPeriod').value;
    let list = [...bonusHistory];
    if (period === 'custom') {
        const start = document.getElementById('customDateStart') && document.getElementById('customDateStart').value;
        const end = document.getElementById('customDateEnd') && document.getElementById('customDateEnd').value;
        if (start && end) list = bonusHistory.filter(r => {
            const d = new Date(r.date.split('.').reverse().join('-'));
            return d >= new Date(start) && d <= new Date(end);
        });
    }
    list.forEach(record => {
        const row = document.createElement('tr');
        row.innerHTML = '<td>' + record.date + '</td><td>' + record.order + '</td><td class="text-success fw-semibold">' + (record.accrued > 0 ? '+' + record.accrued : '') + '</td><td class="text-danger fw-semibold">' + (record.spent > 0 ? '-' + record.spent : '') + '</td><td class="fw-semibold">' + record.balance + '</td>';
        tbody.appendChild(row);
    });
    if (list.length === 0) tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">За период записей не найдено</td></tr>';
}
