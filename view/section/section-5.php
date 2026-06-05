<?php $faqItems = require __DIR__ . '/../../data/faq-data.php'; ?>

<section id="testimonials" class="ls-section ls-testimonials ls-gallery-showcase">
    <div class="ls-container">

        <header class="ls-gallery-showcase__header">
            <p class="ls-eyebrow">Testimoni Klien</p>
            <h2>Apa Kata Mereka?</h2>
        </header>

        <div class="ls-gallery-showcase-slider" data-gallery-slider>
            <button class="ls-gallery-showcase-slider__nav ls-gallery-showcase-slider__nav--prev" type="button" aria-label="Galeri sebelumnya" data-gallery-prev>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" width="22" height="22">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </button>

            <div class="ls-gallery-showcase-slider__viewport">
                <div class="ls-gallery-showcase-slider__track" data-gallery-track>

                    <article class="ls-gallery-showcase-slide" aria-label="Slide 1 dari 3">
                        <div class="ls-gallery-showcase-slide__grid">
                            <figure class="ls-gallery-showcase-slide__item">
                                <img src="./assets/media/cropped/1.png" alt="Testimoni klien 1" loading="lazy" decoding="async">
                            </figure>
                            <figure class="ls-gallery-showcase-slide__item">
                                <img src="./assets/media/cropped/2.png" alt="Testimoni klien 2" loading="lazy" decoding="async">
                            </figure>
                            <figure class="ls-gallery-showcase-slide__item">
                                <img src="./assets/media/cropped/3.png" alt="Testimoni klien 3" loading="lazy" decoding="async">
                            </figure>
                            <figure class="ls-gallery-showcase-slide__item">
                                <img src="./assets/media/cropped/4.png" alt="Testimoni klien 4" loading="lazy" decoding="async">
                            </figure>
                        </div>
                    </article>

                    <article class="ls-gallery-showcase-slide" aria-label="Slide 2 dari 3">
                        <div class="ls-gallery-showcase-slide__grid">
                            <figure class="ls-gallery-showcase-slide__item">
                                <img src="./assets/media/cropped/5.png" alt="Testimoni klien 5" loading="lazy" decoding="async">
                            </figure>
                            <figure class="ls-gallery-showcase-slide__item">
                                <img src="./assets/media/cropped/6.png" alt="Testimoni klien 6" loading="lazy" decoding="async">
                            </figure>
                            <figure class="ls-gallery-showcase-slide__item">
                                <img src="./assets/media/cropped/7.png" alt="Testimoni klien 7" loading="lazy" decoding="async">
                            </figure>
                            <figure class="ls-gallery-showcase-slide__item">
                                <img src="./assets/media/cropped/8.png" alt="Testimoni klien 8" loading="lazy" decoding="async">
                            </figure>
                        </div>
                    </article>

                    <article class="ls-gallery-showcase-slide" aria-label="Slide 3 dari 3">
                        <div class="ls-gallery-showcase-slide__grid ls-gallery-showcase-slide__grid--centered">
                            <figure class="ls-gallery-showcase-slide__item">
                                <img src="./assets/media/cropped/9.png" alt="Testimoni klien 9" loading="lazy" decoding="async">
                            </figure>
                            <figure class="ls-gallery-showcase-slide__item">
                                <img src="./assets/media/cropped/10.png" alt="Testimoni klien 10" loading="lazy" decoding="async">
                            </figure>
                        </div>
                    </article>

                </div>
            </div>

            <button class="ls-gallery-showcase-slider__nav ls-gallery-showcase-slider__nav--next" type="button" aria-label="Galeri berikutnya" data-gallery-next>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" width="22" height="22">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </button>

            <div class="ls-gallery-showcase-slider__dots" role="tablist" aria-label="Pilih galeri" data-gallery-dots>
                <button type="button" class="is-active" role="tab" aria-selected="true" aria-label="Galeri 1" data-gallery-to="0"></button>
                <button type="button" role="tab" aria-selected="false" aria-label="Galeri 2" data-gallery-to="1"></button>
                <button type="button" role="tab" aria-selected="false" aria-label="Galeri 3" data-gallery-to="2"></button>
            </div>

        </div>
    </div>
</section>

<script>
(() => {
    const slider = document.querySelector('[data-gallery-slider]');
    if (!slider) {
        return;
    }

    const track = slider.querySelector('[data-gallery-track]');
    const slides = Array.from(track.children);
    const dots = Array.from(slider.querySelectorAll('[data-gallery-to]'));
    const prevButton = slider.querySelector('[data-gallery-prev]');
    const nextButton = slider.querySelector('[data-gallery-next]');
    let currentIndex = 0;

    const updateSlider = (index) => {
        currentIndex = (index + slides.length) % slides.length;
        track.style.transform = `translateX(-${currentIndex * 100}%)`;

        dots.forEach((dot, dotIndex) => {
            const isActive = dotIndex === currentIndex;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
    };

    prevButton.addEventListener('click', () => updateSlider(currentIndex - 1));
    nextButton.addEventListener('click', () => updateSlider(currentIndex + 1));

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            const target = Number(dot.getAttribute('data-gallery-to'));
            updateSlider(target);
        });
    });

    updateSlider(0);
})();
</script>
