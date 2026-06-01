// =====================================================
// СЛАЙДЕР С ФОТО (с кнопками)
// Критерий: Анимация для улучшения UX
// =====================================================

let slideIndex = 0;                      // Номер текущего слайда
let slides = document.querySelectorAll('.slide');    // Все слайды
let track = document.querySelector('.slider-track'); // Дорожка слайдов

// Показать текущий слайд
function showSlide() {
    if (track) {
        let offset = -slideIndex * 100;
        track.style.transform = 'translateX(' + offset + '%)';
    }
}

// Следующий слайд
function nextSlide() {
    slideIndex = (slideIndex + 1) % slides.length;
    showSlide();
}

// Предыдущий слайд
function prevSlide() {
    slideIndex = (slideIndex - 1 + slides.length) % slides.length;
    showSlide();
}

// Запуск слайдера
if (slides.length) {
    showSlide();
}

// =====================================================
// ИНАЯ УСЛУГА (появляется поле при выборе)
// Критерий: ТЗ - чекбокс "Иная услуга"
// =====================================================
function toggleOtherService() {
    let otherDiv = document.getElementById('od');
    let serviceSelect = document.getElementById('st');
    
    if (otherDiv && serviceSelect) {
        if (serviceSelect.value === 'other') {
            otherDiv.classList.remove('hide');
        } else {
            otherDiv.classList.add('hide');
        }
    }
}

// =====================================================
// МАСКА ТЕЛЕФОНА (автоматическое форматирование)
// Критерий: ТЗ - телефон в формате +7(XXX)-XXX-XX-XX
// Пользователь вводит только цифры, маска ставит скобки и дефисы
// =====================================================

let phoneInputs = document.querySelectorAll('input[type="tel"]');

phoneInputs.forEach(function(input) {
    input.oninput = function() {
        // Оставляем только цифры
        let numbers = this.value.replace(/\D/g, '');
        
        if (numbers.length === 0) {
            this.value = '';
            return;
        }
        
        // Первая цифра должна быть 7
        if (numbers[0] != '7') {
            numbers = '7' + numbers;
        }
        
        // Форматируем номер
        let result = '+7';
        
        if (numbers.length > 1) {
            result += '(' + numbers.slice(1, 4);
        }
        if (numbers.length >= 4) {
            result += ')-' + numbers.slice(4, 7);
        }
        if (numbers.length >= 7) {
            result += '-' + numbers.slice(7, 9);
        }
        if (numbers.length >= 9) {
            result += '-' + numbers.slice(9, 11);
        }
        
        // Ограничиваем длину
        this.value = result.slice(0, 18);
    };
});