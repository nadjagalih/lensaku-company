<?php
$process_steps = require __DIR__ . '/../../data/process-data.php';

$marquee_items = require __DIR__ . '/../../data/services-data.php';
?>

<section id="process" class="ls-section ls-process">
    <div class="ls-container">

        <!-- ─── Header ─── -->
        <div class="process-header">
            <div class="process-eyebrow">Layanan Kami</div>
            <h2>Services</h2>
        </div>

        <!-- ─── Card Grid ─── -->
        <div class="process-grid">
            <?php foreach ($process_steps as $i => $step): ?>
            <div class="process-card reveal<?= $i > 0 ? ' reveal-d' . min($i, 5) : '' ?>">
                <div class="process-card__icon">
                    <?= $step['icon'] ?>
                </div>
                <div class="process-card__num"><?= $step['num'] ?></div>
                <h3 class="process-card__title"><?= $step['title'] ?></h3>
                <p class="process-card__desc"><?= $step['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- ─── Marquee ─── -->
        <div class="ls-why__marquee">
            <div class="marquee-section marquee-a" aria-hidden="true">
                <div class="marquee-track">
                    <?php foreach ($marquee_items as $item): ?>
                        <span class="marquee-item"><?= htmlspecialchars($item) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div><!-- /.ls-container -->
</section>

<script>
(() => {
    const revealEls = document.querySelectorAll('#process .reveal');
    if (!revealEls.length || !('IntersectionObserver' in window)) {
        revealEls.forEach(el => el.classList.add('is-visible'));
        return;
    }
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    revealEls.forEach(el => observer.observe(el));
})();
</script>