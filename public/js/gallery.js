document.addEventListener('DOMContentLoaded', function() {
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    galleryItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.stopPropagation(); // Предотвращаем всплытие
            
            // Переключаем класс .large
            if (this.classList.contains('large')) {
                this.classList.remove('large');
            } else {
                // Убираем класс у всех элементов
                galleryItems.forEach(i => i.classList.remove('large'));
                // Добавляем класс к текущему элементу
                this.classList.add('large');
            }
        });
    });
    
    // Закрываем увеличение при клике вне картинки
    document.addEventListener('click', function() {
        galleryItems.forEach(item => item.classList.remove('large'));
    });
});