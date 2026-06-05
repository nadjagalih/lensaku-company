<?php $faqItems = require __DIR__ . '/../../data/faq-data.php'; ?>

<section id="faq" class="ls-section ls-faq">
    <div class="ls-container">

        <header class="ls-faq__header">
            <h2>FAQ</h2>
            <p class="ls-faq__subtitle">Temukan jawaban atas pertanyaan yang paling sering ditanyakan seputar layanan kami.</p>
        </header>

        <div class="ls-faq__grid">
            <?php foreach ($faqItems as $index => $item): ?>
            <div class="ls-faq__item">
                <button class="ls-faq__question" aria-expanded="false" aria-controls="faq-answer-<?= $index ?>">
                    <span><?= htmlspecialchars($item['question']) ?></span>
                    <span class="ls-faq__icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="20" height="20">
                            <path d="M6 9l6 6 6-6"/>
                        </svg>
                    </span>
                </button>
                <div class="ls-faq__answer" id="faq-answer-<?= $index ?>" role="region">
                    <p><?= $item['answer'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<script>
(() => {
    const items = document.querySelectorAll('.ls-faq__item');
    items.forEach((item) => {
        const btn    = item.querySelector('.ls-faq__question');
        const answer = item.querySelector('.ls-faq__answer');

        btn.addEventListener('click', () => {
            const isOpen = btn.getAttribute('aria-expanded') === 'true';

            // Tutup semua item lain
            items.forEach((other) => {
                other.querySelector('.ls-faq__question').setAttribute('aria-expanded', 'false');
                other.querySelector('.ls-faq__answer').style.maxHeight = null;
                other.classList.remove('is-open');
            });

            // Toggle item yang diklik
            if (!isOpen) {
                btn.setAttribute('aria-expanded', 'true');
                answer.style.maxHeight = answer.scrollHeight + 'px';
                item.classList.add('is-open');
            }
        });
    });
})();
</script>
