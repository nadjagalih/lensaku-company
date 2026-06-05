<?php
/**
 * Section: How We Work / Proses Layanan
 * Lensaku Creative — process.php
 *
 * Berisi 3 opsi layout:
 *   - Opsi 1: Timeline Vertikal   → .ls-process--timeline
 *   - Opsi 2: Horizontal Stepper  → .ls-process--stepper
 *   - Opsi 3: Card Grid           → .ls-process--grid  ← AKTIF (default)
 *
 * Untuk mengganti tampilan, ubah class pada <section> di bawah:
 *   ls-process--timeline | ls-process--stepper | ls-process--grid
 */

$process_steps = [
    [
        'num'   => '01',
        'icon'  => 'ti-clipboard-text',
        'tag'   => 'Mulai di sini',
        'title' => 'Konsultasi &amp; Pengisian Form',
        'desc'  => 'Isi formulir konsultasi agar kami dapat memahami kebutuhan dan ekspektasi project Anda secara menyeluruh.',
    ],
    [
        'num'   => '02',
        'icon'  => 'ti-receipt',
        'tag'   => 'Penawaran',
        'title' => 'Pricelist Sesuai Kebutuhan',
        'desc'  => 'Kami akan menyesuaikan penawaran harga berdasarkan detail kebutuhan yang telah Anda sampaikan.',
    ],
    [
        'num'   => '03',
        'icon'  => 'ti-credit-card',
        'tag'   => 'Konfirmasi',
        'title' => 'Booking Down Payment',
        'desc'  => 'Lakukan pembayaran DP untuk mengkonfirmasi jadwal dan memulai proses pengerjaan project Anda bersama kami.',
    ],
    [
        'num'   => '04',
        'icon'  => 'ti-package',
        'tag'   => 'Persiapan',
        'title' => 'Pengiriman Bahan &amp; Briefing',
        'desc'  => 'Kirimkan seluruh referensi, aset, dan brief yang diperlukan sebagai panduan pengerjaan project.',
    ],
    [
        'num'   => '05',
        'icon'  => 'ti-video',
        'tag'   => 'Eksekusi',
        'title' => 'Proses Pengerjaan, Preview &amp; Revisi',
        'desc'  => 'Kami mengerjakan project Anda secara profesional dan memberikan preview untuk memastikan hasil sesuai harapan.',
    ],
    [
        'num'   => '06',
        'icon'  => 'ti-star',
        'tag'   => 'Selesai',
        'title' => 'Pelunasan &amp; Final Result',
        'desc'  => 'Selesaikan pelunasan pembayaran dan terima hasil akhir project Anda dalam kualitas terbaik.',
    ],
];

$marquee_items = [
    'Video Aftermovie', 'AI Video', 'Short Movie', 'Video Edukasi',
    'Bumper', 'Video Profil', 'Documentary', 'Video Promosi',
    'Teaser', 'Video Endorse', 'Motion Graphic', '3D Animasi',
];
?>

<section id="process" class="ls-section ls-process ls-process--grid">
    <div class="ls-container">

        <!-- ─── Header ─── -->
        <div class="process-header reveal">
            <div class="section-tag"><span class="label">How We Work</span></div>
            <h2>From Brief to Final Cut.</h2>
        </div>

        <!-- ════════════════════════════════════════════
             OPSI 1 — TIMELINE VERTIKAL
             Aktifkan: tambahkan class  ls-process--timeline  pada <section>
        ════════════════════════════════════════════ -->
        <div class="process-timeline">
            <?php foreach ($process_steps as $step): ?>
            <div class="tl-item reveal">
                <div class="tl-dot">
                    <span><?= $step['num'] ?></span>
                </div>
                <div class="tl-card">
                    <p class="tl-tag"><?= $step['tag'] ?></p>
                    <h3 class="tl-title"><?= $step['title'] ?></h3>
                    <p class="tl-desc"><?= $step['desc'] ?></p>
                </div>
                <i class="ti <?= $step['icon'] ?> tl-icon" aria-hidden="true"></i>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- ════════════════════════════════════════════
             OPSI 2 — HORIZONTAL STEPPER
             Aktifkan: tambahkan class  ls-process--stepper  pada <section>
        ════════════════════════════════════════════ -->
        <div class="process-stepper reveal">
            <div class="stepper-track">
                <?php foreach ($process_steps as $i => $step): ?>
                <div class="stepper-item">
                    <div class="stepper-circle">
                        <i class="ti <?= $step['icon'] ?>" aria-hidden="true"></i>
                    </div>
                    <?php if ($i < count($process_steps) - 1): ?>
                        <div class="stepper-line"></div>
                    <?php endif; ?>
                    <p class="stepper-num"><?= $step['num'] ?></p>
                    <p class="stepper-text"><?= $step['title'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ════════════════════════════════════════════
             OPSI 3 — CARD GRID (DEFAULT AKTIF)
             Aktifkan: tambahkan class  ls-process--grid  pada <section>
        ════════════════════════════════════════════ -->
        <div class="process-grid">
            <?php foreach ($process_steps as $i => $step): ?>
            <div class="process-step reveal<?= $i > 0 ? ' reveal-d' . $i : '' ?>">
                <div class="step-top">
                    <span class="process-num"><?= $step['num'] ?></span>
                    <i class="ti <?= $step['icon'] ?> step-icon" aria-hidden="true"></i>
                </div>
                <h3><?= $step['title'] ?></h3>
                <p><?= $step['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- ─── Marquee ─── -->
        <div class="ls-why__marquee">
            <div class="marquee-wrap">
                <div class="marquee-track" aria-hidden="true">
                    <?php for ($r = 0; $r < 2; $r++): ?>
                        <?php foreach ($marquee_items as $item): ?>
                        <span class="marquee-item"><?= $item ?><span class="dot">✦</span></span>
                        <?php endforeach; ?>
                    <?php endfor; ?>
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