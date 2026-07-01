/**
 * Post Hover Section — phs-script.js
 *
 * Enqueue via functions.php:
 * wp_enqueue_script('phs-script', get_template_directory_uri() . '/phs-script.js', array(), false, true);
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        const items  = document.querySelectorAll('.phs-item');
        const slides = document.querySelectorAll('.phs-slide');

        if (!items.length || !slides.length) return;

        function activate(index) {
            items.forEach(function (el) {
                el.classList.remove('is-active');
                el.setAttribute('aria-current', 'false');
            });
            slides.forEach(function (el) {
                el.classList.remove('is-visible');
                el.setAttribute('aria-hidden', 'true');
            });

            const activeItem  = document.querySelector('.phs-item[data-index="' + index + '"]');
            const activeSlide = document.querySelector('.phs-slide[data-index="' + index + '"]');

            if (activeItem) {
                activeItem.classList.add('is-active');
                activeItem.setAttribute('aria-current', 'true');
            }
            if (activeSlide) {
                activeSlide.classList.add('is-visible');
                activeSlide.setAttribute('aria-hidden', 'false');
            }
        }

        items.forEach(function (item) {
            // Mouse hover
            item.addEventListener('mouseenter', function () {
                activate(this.dataset.index);
            });

            // Keyboard accessibility
            item.addEventListener('focus', function () {
                activate(this.dataset.index);
            });

            item.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    const link = this.querySelector('.phs-title a');
                    if (link) link.click();
                }
            });
        });
    });
})();
