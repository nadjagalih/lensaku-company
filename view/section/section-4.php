<section id="services" class="ls-section ls-services">
    <div class="ls-container">
        <header class="ls-services__header">
            <h2>Portofolio</h2>
        </header>

        <div class="ls-services-slider" data-services-slider>
            <button class="ls-services-slider__nav ls-services-slider__nav--prev" type="button" aria-label="Layanan sebelumnya" data-services-prev>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" width="22" height="22">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </button>

            <div class="ls-services-slider__viewport">
                <div class="ls-services-slider__track" data-services-track>
                    <article class="ls-service-slide" aria-label="Slide 1 dari 6">
                        <figure class="ls-service-slide__media" aria-hidden="true">
                            <video autoplay loop muted playsinline preload="metadata">
                                <source src="./assets/media/COVER RECAP AFTERMOVIE.webm" type="video/webm">
                            </video>
                        </figure>
                        <div class="ls-service-slide__content">
                            <h3>Video Aftermovie</h3>
                            <p>Momen acara jadi lebih hidup dengan storytelling yang rapi dan sinematik.</p>
                            <a href="./portfolio?service=aftermovie">Portofolio</a>
                        </div>
                    </article>

                    <article class="ls-service-slide" aria-label="Slide 2 dari 6">
                        <figure class="ls-service-slide__media" aria-hidden="true">
                            <video autoplay loop muted playsinline preload="metadata">
                                <source src="./assets/media/COVER RECAP AFTERMOVIE.webm" type="video/webm">
                            </video>
                        </figure>
                        <div class="ls-service-slide__content">
                            <h3>Short Movie</h3>
                            <p>Produksi naratif pendek untuk promosi, campaign, atau konten kreatif brand.</p>
                            <a href="./portfolio?service=short-movie">Portofolio</a>
                        </div>
                    </article>

                    <article class="ls-service-slide" aria-label="Slide 3 dari 6">
                        <figure class="ls-service-slide__media" aria-hidden="true">
                            <video autoplay loop muted playsinline preload="metadata">
                                <source src="./assets/media/COVER RECAP AFTERMOVIE.webm" type="video/webm">
                            </video>
                        </figure>
                        <div class="ls-service-slide__content">
                            <h3>Video Profil</h3>
                            <p>Perkenalkan identitas brand, organisasi, atau komunitas secara profesional.</p>
                            <a href="./portfolio?service=video-profil">Portofolio</a>
                        </div>
                    </article>

                    <article class="ls-service-slide" aria-label="Slide 4 dari 6">
                        <figure class="ls-service-slide__media" aria-hidden="true">
                            <video autoplay loop muted playsinline preload="metadata">
                                <source src="./assets/media/COVER RECAP AFTERMOVIE.webm" type="video/webm">
                            </video>
                        </figure>
                        <div class="ls-service-slide__content">
                            <h3>Video Lomba</h3>
                            <p>Konsep visual yang kuat untuk kebutuhan kompetisi dan showcase karya.</p>
                            <a href="./portfolio?service=video-lomba">Portofolio</a>
                        </div>
                    </article>

                    <article class="ls-service-slide" aria-label="Slide 5 dari 6">
                        <figure class="ls-service-slide__media" aria-hidden="true">
                            <video autoplay loop muted playsinline preload="metadata">
                                <source src="./assets/media/COVER RECAP AFTERMOVIE.webm" type="video/webm">
                            </video>
                        </figure>
                        <div class="ls-service-slide__content">
                            <h3>Konten Medsos</h3>
                            <p>Format cepat, padat, dan engaging untuk platform Instagram, TikTok, dan Reels.</p>
                            <a href="./portfolio?service=konten-medsos">Portofolio</a>
                        </div>
                    </article>

                    <article class="ls-service-slide" aria-label="Slide 6 dari 6">
                        <figure class="ls-service-slide__media" aria-hidden="true">
                            <video autoplay loop muted playsinline preload="metadata">
                                <source src="./assets/media/COVER RECAP AFTERMOVIE.webm" type="video/webm">
                            </video>
                        </figure>
                        <div class="ls-service-slide__content">
                            <h3>Video Edukasi</h3>
                            <p>Konten informatif yang komunikatif untuk pembelajaran dan publikasi institusi.</p>
                            <a href="./portfolio?service=video-edukasi">Portofolio</a>
                        </div>
                    </article>
                </div>
            </div>

            <button class="ls-services-slider__nav ls-services-slider__nav--next" type="button" aria-label="Layanan berikutnya" data-services-next>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" width="22" height="22">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </button>

            <div class="ls-services-slider__dots" role="tablist" aria-label="Pilih layanan" data-services-dots>
                <button type="button" class="is-active" role="tab" aria-selected="true" aria-label="Layanan 1" data-slide-to="0"></button>
                <button type="button" role="tab" aria-selected="false" aria-label="Layanan 2" data-slide-to="1"></button>
                <button type="button" role="tab" aria-selected="false" aria-label="Layanan 3" data-slide-to="2"></button>
                <button type="button" role="tab" aria-selected="false" aria-label="Layanan 4" data-slide-to="3"></button>
                <button type="button" role="tab" aria-selected="false" aria-label="Layanan 5" data-slide-to="4"></button>
                <button type="button" role="tab" aria-selected="false" aria-label="Layanan 6" data-slide-to="5"></button>
            </div>
        </div>
    </div>
</section>

<script>
(() => {
    const slider = document.querySelector('[data-services-slider]');
    if (!slider) {
        return;
    }

    const track = slider.querySelector('[data-services-track]');
    const slides = Array.from(track.children);
    const dots = Array.from(slider.querySelectorAll('[data-slide-to]'));
    const prevButton = slider.querySelector('[data-services-prev]');
    const nextButton = slider.querySelector('[data-services-next]');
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
            const target = Number(dot.getAttribute('data-slide-to'));
            updateSlider(target);
        });
    });

    updateSlider(0);
})();
</script>
