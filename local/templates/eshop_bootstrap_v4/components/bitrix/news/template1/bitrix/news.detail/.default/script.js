document.addEventListener("DOMContentLoaded", function () {
    const swiper = new Swiper(".swiper", {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        effect: "fade",
        fadeEffect: {
            crossFade: true,
        },
        on: {
            init: function () {
                document
                    .querySelectorAll(".swiper-slide-active .slide-content")
                    .forEach((el) => {
                        el.style.opacity = "1";
                        el.style.transform = "translateY(0)";
                    });
            },
        },
    });
});

Fancybox.bind("[data-fancybox]", {
    // Основные настройки
    dragToClose: true,           // Закрытие перетаскиванием
    closeButton: "top",          // Позиция кнопки закрытия: "top", "inside"
    Thumbs: {
        autoStart: true,         // Автопоказ миниатюр
        hideOnClose: true,       // Скрыть миниатюры при закрытии
    },

    // Переходы между изображениями
    Images: {
        zoom: true,              // Включить зум
        wheel: "zoom",           // Колесико мыши: "zoom", "slide", "close", false
    },

    // Панель инструментов
    Toolbar: {
        display: {
            left: ["infobar"],   // Левая часть: информация
            middle: [],          // Центральная часть
            right: ["thumbs", "close"], // Правая часть: миниатюры, закрыть
        },
    },

    // Анимации
    animated: true,              // Включить анимации
    transition: "slide",         // Анимация перехода: "slide", "fade", "circular", "tube", "zoom-in-out", "rotate"
    transitionDuration: 366,     // Длительность анимации (ms)

    // Полноэкранный режим
    fullscreen: {
        autoStart: false,        // Автоматический полноэкранный режим
    },

    // Защита от закрытия
    trapFocus: true,             // Блокировка фокуса внутри lightbox
    autoFocus: true,             // Автофокус на контенте
    placeFocusBack: true,        // Вернуть фокус после закрытия

    // Кастомные настройки
    idle: false,                 // Скрывать элементы управления при бездействии
    parentEl: "body",            // Родительский элемент
    mainClass: "",               // Дополнительные CSS классы
});