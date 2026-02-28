/**
 * Rental Core Gallery - Centered with no gaps and dark navigation
 */

jQuery(document).ready(function($) {
    'use strict';
    
    const gallerySlider = document.querySelector('.rc-gallery-slider');
    if (!gallerySlider) return;
    
    const slides = gallerySlider.querySelectorAll('.swiper-slide');
    
    const swiper = new Swiper(gallerySlider, {
        loop: true,
        slidesPerView: 'auto', // Авто ширина для лучшего контроля
        centeredSlides: true,
        spaceBetween: 0,
        height: 450,
        allowTouchMove: false,
        grabCursor: false,
        
        // Начинаем с первого слайда, но центрируем
        initialSlide: 0,
        
        // Навигация стрелками
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        
        speed: 400,
        
        // Адаптивные настройки
        breakpoints: {
            320: {
                slidesPerView: 1.4,
            },
            768: {
                slidesPerView: 1.6,
            },
            1024: {
                slidesPerView: 1.8,
            }
        }
    });
    
    // PhotoSwipe для лайтбокса
    if (typeof PhotoSwipe !== 'undefined') {
        const slides = gallerySlider.querySelectorAll('.swiper-slide');
        const items = [];
        
        slides.forEach(slide => {
            if (slide.dataset.pswpSrc) {
                items.push({
                    src: slide.dataset.pswpSrc,
                    w: parseInt(slide.dataset.pswpWidth) || 1200,
                    h: parseInt(slide.dataset.pswpHeight) || 800
                });
            }
        });
        
        slides.forEach((slide, index) => {
            slide.style.cursor = 'pointer';
            slide.addEventListener('click', () => {
                new PhotoSwipe({
                    dataSource: items,
                    index: index,
                    bgOpacity: 0.9,
                    tapToClose: true
                }).init();
            });
        });
    }
});