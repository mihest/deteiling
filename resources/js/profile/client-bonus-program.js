// Логика страницы Программа лояльности
import { updateVehicleSelect } from './client/common.js';

document.addEventListener('DOMContentLoaded', function() {
    updateVehicleSelect();
    
    // Загружаем данные с сервера
    if (typeof window !== 'undefined' && window.loyaltyData) {
        const data = window.loyaltyData;
        
        // Обновляем прогресс-бар
        const progressBar = document.getElementById('progressBar');
        if (progressBar) {
            progressBar.style.width = data.progress + '%';
        }
        
        // Добавляем маркеры уровней на прогресс-бар
        const loyaltyProgress = document.getElementById('loyaltyProgress');
        const levelMarkers = document.getElementById('levelMarkers');
        
        if (loyaltyProgress && data.programs && data.programs.length > 0) {
            // Очищаем существующие маркеры
            loyaltyProgress.querySelectorAll('.level-marker').forEach(m => m.remove());
            
            // Определяем максимальную сумму расходов для расчета позиций маркеров
            const maxExpenses = Math.max(...data.programs.map(p => p.to_sum_expenses || p.from_sum_expenses));
            
            // Добавляем маркеры для каждого уровня
            data.programs.forEach(program => {
                if (program.to_sum_expenses && maxExpenses > 0) {
                    const position = (program.to_sum_expenses / maxExpenses) * 100;
                    const marker = document.createElement('div');
                    marker.className = 'level-marker';
                    marker.style.left = position + '%';
                    marker.title = program.name + ' (' + program.sale + '%)';
                    loyaltyProgress.appendChild(marker);
                }
            });
        }
        
        // Обновляем маркеры под прогресс-баром
        if (levelMarkers && data.programs && data.programs.length > 0) {
            levelMarkers.innerHTML = '';
            data.programs.forEach(program => {
                const marker = document.createElement('small');
                marker.className = 'text-muted';
                const expensesText = program.to_sum_expenses 
                    ? number_format(program.from_sum_expenses) + ' - ' + number_format(program.to_sum_expenses) + ' руб.'
                    : number_format(program.from_sum_expenses) + '+ руб.';
                marker.textContent = program.sale + '% (' + expensesText + ')';
                levelMarkers.appendChild(marker);
            });
        }
    }
});

function number_format(number) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
}
