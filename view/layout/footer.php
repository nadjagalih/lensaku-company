<?php
$year          = date('Y');
$brand         = 'LENSAKU CREATIVE';
$tagline       = 'Partner Beresin Projectmu';
$whatsapp_url  = 'https://wa.me/6281234567890';
$pricelist_url = 'http://linktr.ee/lensakupricelist';
$instagram_url = 'https://instagram.com/lensakucreative';
$email         = 'hello@lensakucreative.com';

$services = [
    ['label' => 'Video Aftermovie', 'slug' => 'aftermovie'],
    ['label' => 'Short Movie', 'slug' => 'short-movie'],
    ['label' => 'Video Profil', 'slug' => 'video-profil'],
    ['label' => 'Video Lomba', 'slug' => 'video-lomba'],
    ['label' => 'Konten Medsos', 'slug' => 'konten-medsos'],
    ['label' => 'Video Edukasi', 'slug' => 'video-edukasi'],
];
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

<footer class="lc-footer">
    <div class="lc-footer__body">
        <div class="lc-footer__brand">
            <a href="./" class="lc-footer__logo" aria-label="LENSAKU CREATIVE">
                <img src="./assets/media/a25e5a4e29dd3305fccbc883cb05430c.png" alt="Logo LENSAKU CREATIVE" loading="lazy" decoding="async">
            </a>
            <p class="lc-footer__address"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> East Java, Indonesia</p>
        </div>

        <nav class="lc-footer__col lc-footer__services" aria-label="Quick Link Layanan">
            <div class="lc-footer__col-title">Layanan</div>
            <ul class="lc-footer__links">
                <?php foreach ($services as $service): ?>
                <li>
                    <a href="./portfolio?service=<?= rawurlencode($service['slug']) ?>">
                        <?= htmlspecialchars($service['label']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="lc-footer__col lc-footer__contact">
            <div class="lc-footer__col-title">Hubungi Kami</div>
            <div class="lc-contact-list">
                <div class="lc-contact-row">
                    <span class="lc-contact-row__icon" aria-hidden="true"><i class="fa-brands fa-whatsapp"></i></span>
                    <div>
                        <p class="lc-contact-row__label">WhatsApp</p>
                        <a class="lc-contact-row__value" href="<?= htmlspecialchars($whatsapp_url) ?>" target="_blank" rel="noopener noreferrer">Chat WhatsApp</a>
                    </div>
                </div>

                <div class="lc-contact-row">
                    <span class="lc-contact-row__icon" aria-hidden="true"><i class="fa-solid fa-envelope"></i></span>
                    <div>
                        <p class="lc-contact-row__label">Email</p>
                        <a class="lc-contact-row__value" href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a>
                    </div>
                </div>

                <div class="lc-contact-row">
                    <span class="lc-contact-row__icon" aria-hidden="true"><i class="fa-brands fa-instagram"></i></span>
                    <div>
                        <p class="lc-contact-row__label">Instagram</p>
                        <a class="lc-contact-row__value" href="<?= htmlspecialchars($instagram_url) ?>" target="_blank" rel="noopener noreferrer">@lensakucreative</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="lc-footer__divider"></div>

    <div class="lc-footer__bottom">
        <p class="lc-footer__copy">
            &copy; <?= $year ?> <strong><?= htmlspecialchars($brand) ?></strong>. All rights reserved.
        </p>

        <nav class="lc-footer__legal" aria-label="Legal">
            <a href="#">Kebijakan Privasi</a>
            <a href="#">Syarat &amp; Ketentuan</a>
        </nav>
    </div>
</footer>
