import './bootstrap';

import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

/* SLIDER GURU */
document.addEventListener("DOMContentLoaded", () => {
    const slider = document.getElementById('slider-guru');
    const btnNext = document.getElementById('btn-next');
    const btnPrev = document.getElementById('btn-prev');

    if (!slider || !btnNext || !btnPrev) return; // agar tidak error di halaman lain

    let scrollAmount = 240;

    btnNext.addEventListener('click', () => {
        slider.scrollLeft += scrollAmount;
    });

    btnPrev.addEventListener('click', () => {
        slider.scrollLeft -= scrollAmount;
    });

    setInterval(() => {
        slider.scrollLeft += scrollAmount;

        if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth) {
            slider.scrollLeft = 0;
        }
    }, 3000);
});
