/* Inicializa todo [data-slider] da página. Opções do Swiper vêm do próprio atributo em JSON. */
(function () {
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('[data-slider]').forEach(function (root) {
        var options = JSON.parse(root.dataset.slider || '{}');
        var prev = root.querySelector('[data-slider-prev]');
        var next = root.querySelector('[data-slider-next]');
        var dots = root.querySelector('[data-slider-dots]');
        var progress = root.querySelector('[data-slider-progress]');

        if (reducedMotion) {
            delete options.autoplay;
        }

        new Swiper(root.querySelector('.swiper'), Object.assign({
            spaceBetween: 8,
            rewind: !options.loop,
            watchOverflow: true,
            on: progress ? {
                autoplayTimeLeft: function (swiper, timeLeft, percentage) {
                    progress.style.width = ((1 - percentage) * 100) + '%';
                }
            } : {},
            navigation: { prevEl: prev, nextEl: next, lockClass: 'hidden' },
            pagination: dots ? {
                el: dots,
                clickable: true,
                lockClass: 'hidden',
                /* Losango (quadrado girado 45°) com uma bolinha no meio; o ativo acende na cor do tema. */
                renderBullet: function (index, className) {
                    return '<button type="button" aria-label="Página ' + (index + 1) + '" class="' + className + ' flex h-3.5 w-3.5 rotate-45 items-center justify-center border border-zinc-600 bg-surface transition-colors hover:border-zinc-400 [&.swiper-pagination-bullet-active]:border-brand-400 [&.swiper-pagination-bullet-active]:bg-brand-500/20">'
                        + '<span class="h-1.5 w-1.5 rounded-full bg-zinc-600 transition-colors [.swiper-pagination-bullet-active>&]:bg-brand-400"></span>'
                        + '</button>';
                }
            } : false
        }, options));
    });
}());
