/**
 * ==========================================================
 * EXHIBITIO — HERO SLIDER INITIALIZATION
 * Swiper 10
 * ==========================================================
 */

(function () {

    'use strict';

    function initializeHeroSlider() {

        if (typeof Swiper === 'undefined') {
            console.warn('Exhibitio: Swiper library not loaded.');
            return;
        }

        const sliders = document.querySelectorAll(
            '.hero-slider.swiper'
        );

        sliders.forEach(function (slider) {

            // Prevent duplicate initialization.
            if (slider.swiper) {
                return;
            }

            const slides = slider.querySelectorAll(
                '.swiper-wrapper > .swiper-slide'
            );

            const slideCount = slides.length;

            if (!slideCount) {
                return;
            }

            const hasMultipleSlides = slideCount > 1;

            const pagination = slider.querySelector(
                '.swiper-pagination'
            );

            const nextButton = slider.querySelector(
                '.swiper-button-next'
            );

            const prevButton = slider.querySelector(
                '.swiper-button-prev'
            );

            new Swiper(slider, {

                /* ==========================================
                   SLIDE EFFECT
                ========================================== */

                effect: 'fade',

                fadeEffect: {
                    crossFade: true
                },

                speed: 800,

                slidesPerView: 1,
                slidesPerGroup: 1,

                loop: hasMultipleSlides,

                /* ==========================================
                   AUTOPLAY
                ========================================== */

                autoplay: hasMultipleSlides ? {
                    delay: 7000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                    waitForTransition: true
                } : false,

                /* ==========================================
                   PAGINATION
                ========================================== */

                pagination: pagination ? {
                    el: pagination,
                    clickable: true
                } : false,

                /* ==========================================
                   NAVIGATION
                ========================================== */

                navigation: nextButton && prevButton ? {
                    nextEl: nextButton,
                    prevEl: prevButton
                } : false,

                /* ==========================================
                   TOUCH AND BUTTON INTERACTION
                ========================================== */

                allowTouchMove: hasMultipleSlides,

                // Do not initiate dragging on hyperlinks.
                noSwiping: true,
                noSwipingSelector: 'a, button',

                // Preserve normal hyperlink click behavior.
                preventClicks: true,
                preventClicksPropagation: true,

                touchStartPreventDefault: false,

                /* ==========================================
                   LAYOUT OBSERVERS
                ========================================== */

                observer: true,
                observeParents: true,

                /* ==========================================
                   ACCESSIBILITY
                ========================================== */

                a11y: {
                    enabled: true
                }

            });

        });

    }

    /* ==============================================
       INITIALIZE WHEN DOM IS READY
    ============================================== */

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeHeroSlider
        );

    } else {

        initializeHeroSlider();

    }

})();