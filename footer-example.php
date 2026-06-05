<?php
// ============================================================
// footer.php — LENSAKU CREATIVE
// Cara pakai: <?php include 'footer.php'; ?>
// ============================================================

$year          = date('Y');
$brand         = 'LENSAKU CREATIVE';
$tagline       = 'Partner Beresin Projectmu';
$whatsapp_url  = 'https://wa.me/6281234567890';
$pricelist_url = 'http://linktr.ee/lensakupricelist';
$instagram_url = 'https://instagram.com/lensakucreative';
$email         = 'hello@lensakucreative.com';

$nav_links = [
    'Layanan'      => '#section-services',
    'Kenapa Kami'  => '#section-why',
    'Portofolio'   => '#section-testimonials',
    'Kontak'       => $whatsapp_url,
    'Pricelist'    => $pricelist_url,
];

$services = [
    'Video Aftermovie',
    'Short Movie',
    'Video Profil',
    'Video Lomba',
    'Konten Medsos',
    'Video Edukasi',
];
?>

<!-- ══════════════════════════════════════════════
     FOOTER LENSAKU CREATIVE
     ══════════════════════════════════════════════ -->
<style>
/* ── FONT IMPORT (skip jika sudah di head utama) ── */
@import url('https://fonts.googleapis.com/css2?family=Anton&family=Poppins:wght@300;400;500;600&display=swap');

/* ── VARIABLES ── */
:root {
    --lc-gold:       #ffc000;
    --lc-gold-dark:  #997300;
    --lc-gold-muted: rgba(255,192,0,.12);
    --lc-black:      #000000;
    --lc-surface:    #0d0d0d;
    --lc-border:     rgba(255,255,255,.07);
    --lc-muted:      #666;
    --lc-dim:        #444;
}

/* ── FOOTER SHELL ── */
footer.lc-footer {
    background: var(--lc-surface);
    border-top: 1px solid var(--lc-border);
    font-family: 'Poppins', sans-serif;
    color: #fff;
    position: relative;
    overflow: hidden;
}

/* large watermark text */
footer.lc-footer::before {
    content: 'LENSAKU';
    position: absolute;
    bottom: -0.15em;
    left: -0.05em;
    font-family: 'Anton', sans-serif;
    font-size: clamp(6rem, 18vw, 18rem);
    line-height: 1;
    color: transparent;
    -webkit-text-stroke: 1px rgba(255,192,0,.055);
    pointer-events: none;
    user-select: none;
    white-space: nowrap;
    letter-spacing: -.01em;
}

/* ── TOP STRIP — CTA bar ── */
.lc-footer__cta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
    padding: 2.2rem 5%;
    border-bottom: 1px solid var(--lc-border);
    position: relative;
    z-index: 1;
}

.lc-footer__cta-text {
    display: flex;
    flex-direction: column;
    gap: .15rem;
}

.lc-footer__cta-label {
    font-size: .68rem;
    letter-spacing: .25em;
    text-transform: uppercase;
    color: var(--lc-gold);
    font-weight: 500;
}

.lc-footer__cta-headline {
    font-family: 'Anton', sans-serif;
    font-size: clamp(1.4rem, 3.2vw, 2.6rem);
    letter-spacing: .03em;
    text-transform: uppercase;
    line-height: 1;
    color: #fff;
}

.lc-footer__cta-actions {
    display: flex;
    gap: .8rem;
    flex-shrink: 0;
    flex-wrap: wrap;
}

.lc-btn {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: .78rem;
    font-weight: 600;
    letter-spacing: .07em;
    text-transform: uppercase;
    padding: .7rem 1.6rem;
    border-radius: 3px;
    transition: all .22s ease;
    white-space: nowrap;
}

.lc-btn--gold {
    background: var(--lc-gold);
    color: #000;
}
.lc-btn--gold:hover {
    background: #ffe066;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(255,192,0,.25);
}

.lc-btn--outline {
    border: 1px solid rgba(255,255,255,.2);
    color: #fff;
    background: transparent;
}
.lc-btn--outline:hover {
    border-color: var(--lc-gold);
    color: var(--lc-gold);
    transform: translateY(-2px);
}

/* ── MAIN BODY ── */
.lc-footer__body {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1.3fr;
    gap: 3rem;
    padding: 4rem 5% 3.5rem;
    position: relative;
    z-index: 1;
}

/* ── COL 1: Brand ── */
.lc-footer__brand {}

.lc-footer__logo {
    font-family: 'Anton', sans-serif;
    font-size: 1.5rem;
    letter-spacing: .1em;
    color: #fff;
    text-decoration: none;
    display: inline-block;
    margin-bottom: .7rem;
    line-height: 1;
}

.lc-footer__logo span { color: var(--lc-gold); }

.lc-footer__tagline {
    font-size: .82rem;
    color: var(--lc-muted);
    font-weight: 300;
    line-height: 1.6;
    max-width: 280px;
    margin-bottom: 1.8rem;
}

/* social icons */
.lc-footer__socials {
    display: flex;
    gap: .6rem;
}

.lc-social-link {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: 1px solid var(--lc-border);
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: var(--lc-muted);
    transition: all .22s;
    font-size: .8rem;
}

.lc-social-link:hover {
    border-color: var(--lc-gold);
    color: var(--lc-gold);
    background: var(--lc-gold-muted);
    transform: translateY(-2px);
}

.lc-social-link svg {
    width: 16px;
    height: 16px;
    fill: currentColor;
}

/* ── COL 2 & 3: Navigation links ── */
.lc-footer__nav-col {}

.lc-footer__col-title {
    font-size: .65rem;
    letter-spacing: .22em;
    text-transform: uppercase;
    color: var(--lc-gold);
    font-weight: 600;
    margin-bottom: 1.2rem;
    padding-bottom: .6rem;
    border-bottom: 1px solid var(--lc-border);
}

.lc-footer__links {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: .55rem;
}

.lc-footer__links li a {
    text-decoration: none;
    color: var(--lc-muted);
    font-size: .82rem;
    font-weight: 400;
    transition: all .18s;
    display: inline-flex;
    align-items: center;
    gap: .4rem;
}

.lc-footer__links li a::before {
    content: '—';
    color: var(--lc-dim);
    font-size: .6rem;
    transition: color .18s, transform .18s;
}

.lc-footer__links li a:hover {
    color: #fff;
    padding-left: .3rem;
}

.lc-footer__links li a:hover::before {
    color: var(--lc-gold);
}

/* ── COL 4: Contact info ── */
.lc-footer__contact {}

.lc-contact-items {
    display: flex;
    flex-direction: column;
    gap: 1.1rem;
}

.lc-contact-item {}

.lc-contact-item__label {
    font-size: .6rem;
    letter-spacing: .2em;
    text-transform: uppercase;
    color: var(--lc-gold);
    font-weight: 600;
    margin-bottom: .18rem;
}

.lc-contact-item__value {
    font-size: .82rem;
    color: var(--lc-muted);
    font-weight: 300;
    line-height: 1.5;
}

.lc-contact-item__value a {
    color: var(--lc-muted);
    text-decoration: none;
    transition: color .18s;
}

.lc-contact-item__value a:hover { color: var(--lc-gold); }

/* ── DIVIDER ── */
.lc-footer__divider {
    height: 1px;
    background: var(--lc-border);
    margin: 0 5%;
    position: relative;
    z-index: 1;
}

/* gold dot on divider */
.lc-footer__divider::before {
    content: '';
    position: absolute;
    left: 0;
    top: -1px;
    width: 48px;
    height: 2px;
    background: linear-gradient(90deg, var(--lc-gold-dark), var(--lc-gold));
}

/* ── BOTTOM BAR ── */
.lc-footer__bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem 5%;
    position: relative;
    z-index: 1;
    gap: 1rem;
    flex-wrap: wrap;
}

.lc-footer__copy {
    font-size: .72rem;
    color: var(--lc-dim);
    font-weight: 300;
    letter-spacing: .04em;
}

.lc-footer__copy strong {
    color: var(--lc-muted);
    font-weight: 500;
}

.lc-footer__badge {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    font-size: .68rem;
    color: var(--lc-dim);
    letter-spacing: .08em;
    text-transform: uppercase;
}

.lc-footer__badge-dot {
    width: 6px;
    height: 6px;
    background: var(--lc-gold);
    border-radius: 50%;
    animation: lc-pulse 2s ease-in-out infinite;
}

@keyframes lc-pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: .5; transform: scale(.7); }
}

.lc-footer__legal {
    display: flex;
    gap: 1.5rem;
}

.lc-footer__legal a {
    font-size: .68rem;
    color: var(--lc-dim);
    text-decoration: none;
    letter-spacing: .06em;
    transition: color .18s;
}

.lc-footer__legal a:hover { color: var(--lc-muted); }

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
    .lc-footer__body {
        grid-template-columns: 1fr 1fr;
        gap: 2.5rem;
    }
    .lc-footer__brand { grid-column: 1 / -1; }
}

@media (max-width: 640px) {
    .lc-footer__cta {
        flex-direction: column;
        align-items: flex-start;
        padding: 1.8rem 5%;
    }

    .lc-footer__body {
        grid-template-columns: 1fr;
        gap: 2rem;
        padding: 2.5rem 5%;
    }

    .lc-footer__brand { grid-column: unset; }

    .lc-footer__bottom {
        flex-direction: column;
        align-items: flex-start;
        gap: .8rem;
    }

    .lc-footer__legal { flex-wrap: wrap; gap: 1rem; }
}
</style>

<footer class="lc-footer">

    <!-- ── CTA STRIP ── -->
    <div class="lc-footer__cta">
        <div class="lc-footer__cta-text">
            <span class="lc-footer__cta-label">Siap Berkolaborasi?</span>
            <span class="lc-footer__cta-headline">Beresin Project Videomu&nbsp;Sekarang</span>
        </div>
        <div class="lc-footer__cta-actions">
            <a href="<?= htmlspecialchars($whatsapp_url) ?>" target="_blank" class="lc-btn lc-btn--gold">
                <!-- WhatsApp icon -->
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.553 4.116 1.524 5.855L.057 23.5l5.799-1.522A11.95 11.95 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.6c-1.98 0-3.83-.528-5.427-1.452l-.389-.23-4.036 1.059 1.077-3.934-.254-.403A9.553 9.553 0 012.4 12C2.4 6.699 6.699 2.4 12 2.4S21.6 6.699 21.6 12 17.301 21.6 12 21.6z"/></svg>
                Chat WhatsApp
            </a>
            <a href="<?= htmlspecialchars($pricelist_url) ?>" target="_blank" class="lc-btn lc-btn--outline">
                Lihat Pricelist →
            </a>
        </div>
    </div>

    <!-- ── MAIN BODY ── -->
    <div class="lc-footer__body">

        <!-- COL 1: Brand -->
        <div class="lc-footer__brand">
            <a href="#" class="lc-footer__logo">LENS<span>AKU</span> CREATIVE</a>
            <p class="lc-footer__tagline">
                <?= htmlspecialchars($tagline) ?> — dari aftermovie hingga konten media sosial, semua bisa kami kerjain.
            </p>

            <!-- Social links -->
            <div class="lc-footer__socials">

                <!-- Instagram -->
                <a href="<?= htmlspecialchars($instagram_url) ?>" target="_blank" class="lc-social-link" title="Instagram">
                    <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>

                <!-- WhatsApp -->
                <a href="<?= htmlspecialchars($whatsapp_url) ?>" target="_blank" class="lc-social-link" title="WhatsApp">
                    <svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347zm-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884zm8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                </a>

                <!-- Email -->
                <a href="mailto:<?= htmlspecialchars($email) ?>" class="lc-social-link" title="Email">
                    <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                </a>

                <!-- Linktree -->
                <a href="<?= htmlspecialchars($pricelist_url) ?>" target="_blank" class="lc-social-link" title="Pricelist">
                    <svg viewBox="0 0 24 24"><path d="M7.953 15.066c-.08.163-.08.324 0 .486l2.54 4.402c.08.163.24.244.4.244h2.214c.16 0 .32-.081.4-.244l2.54-4.402c.08-.162.08-.323 0-.486l-2.54-4.402c-.08-.163-.24-.244-.4-.244h-2.214c-.16 0-.32.081-.4.244l-2.54 4.402zM12 2L4 7v10l8 5 8-5V7l-8-5z"/></svg>
                </a>
            </div>
        </div>

        <!-- COL 2: Navigasi -->
        <div class="lc-footer__nav-col">
            <div class="lc-footer__col-title">Navigasi</div>
            <ul class="lc-footer__links">
                <?php foreach ($nav_links as $label => $href): ?>
                <li>
                    <a href="<?= htmlspecialchars($href) ?>"
                       <?= (strpos($href, 'http') === 0) ? 'target="_blank"' : '' ?>>
                        <?= htmlspecialchars($label) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- COL 3: Layanan -->
        <div class="lc-footer__nav-col">
            <div class="lc-footer__col-title">Layanan</div>
            <ul class="lc-footer__links">
                <?php foreach ($services as $service): ?>
                <li>
                    <a href="<?= htmlspecialchars($pricelist_url) ?>" target="_blank">
                        <?= htmlspecialchars($service) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- COL 4: Kontak -->
        <div class="lc-footer__contact">
            <div class="lc-footer__col-title">Hubungi Kami</div>
            <div class="lc-contact-items">

                <div class="lc-contact-item">
                    <div class="lc-contact-item__label">WhatsApp</div>
                    <div class="lc-contact-item__value">
                        <a href="<?= htmlspecialchars($whatsapp_url) ?>" target="_blank">Chat Sekarang →</a>
                    </div>
                </div>

                <div class="lc-contact-item">
                    <div class="lc-contact-item__label">Email</div>
                    <div class="lc-contact-item__value">
                        <a href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a>
                    </div>
                </div>

                <div class="lc-contact-item">
                    <div class="lc-contact-item__label">Instagram</div>
                    <div class="lc-contact-item__value">
                        <a href="<?= htmlspecialchars($instagram_url) ?>" target="_blank">@lensakucreative</a>
                    </div>
                </div>

                <div class="lc-contact-item">
                    <div class="lc-contact-item__label">Pricelist</div>
                    <div class="lc-contact-item__value">
                        <a href="<?= htmlspecialchars($pricelist_url) ?>" target="_blank">linktr.ee/lensakupricelist</a>
                    </div>
                </div>

                <div class="lc-contact-item">
                    <div class="lc-contact-item__label">Jam Layanan</div>
                    <div class="lc-contact-item__value">Konsultasi 24 Jam</div>
                </div>

            </div>
        </div>

    </div><!-- /lc-footer__body -->

    <!-- ── DIVIDER ── -->
    <div class="lc-footer__divider"></div>

    <!-- ── BOTTOM BAR ── -->
    <div class="lc-footer__bottom">

        <p class="lc-footer__copy">
            &copy; <?= $year ?> <strong><?= htmlspecialchars($brand) ?></strong>. All rights reserved.
        </p>

        <div class="lc-footer__badge">
            <span class="lc-footer__badge-dot"></span>
            Konsultasi 24 Jam
        </div>

        <nav class="lc-footer__legal" aria-label="Legal">
            <a href="#">Kebijakan Privasi</a>
            <a href="#">Syarat &amp; Ketentuan</a>
        </nav>

    </div>

</footer>