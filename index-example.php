<?php
// LENSAKU CREATIVE - Company Profile
$company_name = "LENSAKU CREATIVE";
$tagline = "Partner Beresin Projectmu";
$whatsapp = "https://wa.me/6281234567890"; // ganti dengan nomor WA asli
$pricelist = "http://linktr.ee/lensakupricelist";
$instagram = "https://instagram.com/lensakucreative"; // ganti jika berbeda

$services = [
    [
        "title" => "Video Aftermovie",
        "desc" => "Layanan ini untuk project video dokumentasi kegiatan, Workshop, KKN, dan acara lainnya.",
        "icon" => "🎬"
    ],
    [
        "title" => "Short Movie",
        "desc" => "Layanan untuk project film pendek dari berbagai kebutuhan seprti pelajar, mahasiswa, dan instansi.",
        "icon" => "🎥"
    ],
    [
        "title" => "Video Profil",
        "desc" => "Layanan ini untuk project video profil organisasi, mahasiswa, komunitas, dan instansinya.",
        "icon" => "🎞️"
    ],
    [
        "title" => "Video Lomba",
        "desc" => "Layanan ini untuk project video berbagai kebutuhan lomba dari pelajar, mahasiswa dan instansi.",
        "icon" => "🏆"
    ],
    [
        "title" => "Konten Medsos",
        "desc" => "Layanan ini untuk project video satuan maupun paket untuk platform media sosial content.",
        "icon" => "📱"
    ],
    [
        "title" => "Video Edukasi",
        "desc" => "Layanan ini untuk project video yang bersifat edukasi pada informasi maupun pembelajaran yang bersifat edukasif.",
        "icon" => "📚"
    ],
];

$reasons = [
    ["bold" => "Fokus dan profesional", "text" => "menangani berbagai jenis konten video"],
    ["bold" => "Layanan", "text" => "konsultasi dan pengerjaan project", "bold2" => "24 jam"],
    ["bold" => null, "text" => "Bisa video satuan maupun sistem", "bold2" => "paketan lebih hemat"],
    ["bold" => "Telah mengerjakan", "bold3" => "lebih dari 500+", "text" => "project video dari berbagai daerah"],
    ["bold" => null, "text" => "Dapat", "bold2" => "menyesuaikan budget sendiri", "text2" => "sesuai kebutuhan project"],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $company_name ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #FFC000;
            --gold-dark: #997300;
            --gold-light: #FFD966;
            --black: #000000;
            --gray-dark: #0f0f0f;
            --gray-mid: #1a1a1a;
            --gray-light: #2a2a2a;
            --white: #FFFFFF;
            --text-muted: #888;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            background: var(--black);
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
        }

        /* ── NOISE TEXTURE OVERLAY ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 999;
            opacity: .4;
        }

        /* ── NAVBAR ── */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.2rem 4rem;
            background: rgba(0,0,0,.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,192,0,.15);
        }

        .nav-logo {
            font-family: 'Oswald', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: .12em;
            color: var(--white);
        }

        .nav-logo span { color: var(--gold); }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-muted);
            font-size: .82rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            font-weight: 500;
            transition: color .2s;
        }

        .nav-links a:hover { color: var(--gold); }

        .nav-cta {
            background: var(--gold);
            color: var(--black) !important;
            padding: .5rem 1.4rem;
            border-radius: 2px;
            font-weight: 700 !important;
            transition: background .2s !important;
        }

        .nav-cta:hover { background: var(--gold-light) !important; color: var(--black) !important; }

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 8rem 4rem 4rem;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: '';
            position: absolute;
            right: -10%;
            top: 50%;
            transform: translateY(-50%);
            width: 55vw;
            height: 55vw;
            background: radial-gradient(ellipse, rgba(255,192,0,.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-eyebrow {
            font-size: .78rem;
            letter-spacing: .3em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: .8rem;
        }

        .hero-eyebrow::before {
            content: '';
            display: block;
            width: 2.5rem;
            height: 1px;
            background: var(--gold);
        }

        .hero h1 {
            font-family: 'Oswald', sans-serif;
            font-size: clamp(3.5rem, 9vw, 8rem);
            font-weight: 700;
            line-height: .95;
            letter-spacing: -.02em;
            text-transform: uppercase;
            max-width: 700px;
            margin-bottom: 1rem;
        }

        .hero h1 .outline {
            -webkit-text-stroke: 1.5px var(--white);
            color: transparent;
        }

        .hero h1 .gold { color: var(--gold); }

        .hero-sub {
            font-size: 1.1rem;
            color: var(--text-muted);
            font-weight: 300;
            margin-bottom: 3rem;
            max-width: 400px;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .9rem 2rem;
            background: var(--gold);
            color: var(--black);
            text-decoration: none;
            font-weight: 700;
            font-size: .9rem;
            letter-spacing: .05em;
            text-transform: uppercase;
            border-radius: 2px;
            transition: all .25s;
        }

        .btn-primary:hover {
            background: var(--gold-light);
            transform: translateY(-2px);
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .9rem 2rem;
            border: 1px solid rgba(255,255,255,.2);
            color: var(--white);
            text-decoration: none;
            font-weight: 500;
            font-size: .9rem;
            letter-spacing: .05em;
            text-transform: uppercase;
            border-radius: 2px;
            transition: all .25s;
        }

        .btn-outline:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        /* floating badge */
        .hero-stat {
            position: absolute;
            right: 8%;
            bottom: 15%;
            background: var(--gray-mid);
            border: 1px solid rgba(255,192,0,.2);
            border-radius: 4px;
            padding: 1.5rem 2rem;
            text-align: center;
        }

        .hero-stat-num {
            font-family: 'Oswald', sans-serif;
            font-size: 3rem;
            font-weight: 700;
            color: var(--gold);
            line-height: 1;
        }

        .hero-stat-label {
            font-size: .78rem;
            color: var(--text-muted);
            letter-spacing: .1em;
            text-transform: uppercase;
            margin-top: .3rem;
        }

        /* ── SECTION BASE ── */
        section { padding: 6rem 4rem; }

        .section-label {
            font-size: .72rem;
            letter-spacing: .3em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1rem;
        }

        .section-title {
            font-family: 'Oswald', sans-serif;
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: -.01em;
            line-height: 1.05;
            margin-bottom: 1rem;
        }

        .section-title .outline {
            -webkit-text-stroke: 1px var(--white);
            color: transparent;
        }

        /* ── DIVIDER ── */
        .gold-line {
            width: 3rem;
            height: 3px;
            background: linear-gradient(90deg, var(--gold-dark), var(--gold));
            margin: 1.5rem 0 3rem;
        }

        /* ── WHY SECTION ── */
        .why-section {
            background: var(--gray-dark);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5rem;
            align-items: center;
        }

        .reason-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 1.4rem;
        }

        .reason-item {
            display: flex;
            gap: 1.2rem;
            align-items: flex-start;
            padding-bottom: 1.4rem;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }

        .reason-item:last-child { border-bottom: none; padding-bottom: 0; }

        .reason-num {
            font-family: 'Oswald', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: rgba(255,192,0,.2);
            line-height: 1;
            flex-shrink: 0;
            width: 2.5rem;
        }

        .reason-text {
            font-size: .95rem;
            line-height: 1.6;
            color: var(--text-muted);
        }

        .reason-text strong { color: var(--white); font-weight: 600; }

        .why-visual {
            position: relative;
        }

        .why-big-text {
            font-family: 'Oswald', sans-serif;
            font-size: clamp(5rem, 12vw, 10rem);
            font-weight: 700;
            text-transform: uppercase;
            -webkit-text-stroke: 1px rgba(255,192,0,.15);
            color: transparent;
            line-height: .9;
            user-select: none;
        }

        .why-card {
            position: absolute;
            bottom: -2rem;
            right: -1rem;
            background: var(--gold);
            color: var(--black);
            padding: 1.5rem 2rem;
            border-radius: 2px;
            font-family: 'Oswald', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            max-width: 220px;
            line-height: 1.2;
        }

        /* ── SERVICES ── */
        .services-section { background: var(--black); }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.06);
        }

        .service-card {
            background: var(--gray-dark);
            padding: 2.5rem;
            transition: background .25s;
            cursor: default;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--gold-dark), var(--gold));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .35s;
        }

        .service-card:hover { background: #111; }
        .service-card:hover::before { transform: scaleX(1); }

        .service-icon {
            font-size: 2rem;
            margin-bottom: 1.2rem;
            display: block;
        }

        .service-title {
            font-family: 'Oswald', sans-serif;
            font-size: 1.3rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: .7rem;
            color: var(--white);
        }

        .service-desc {
            font-size: .85rem;
            line-height: 1.65;
            color: var(--text-muted);
        }

        /* ── PORTFOLIO TEASER ── */
        .portfolio-section {
            background: var(--gray-dark);
            text-align: center;
        }

        .portfolio-section .section-label { justify-content: center; display: flex; }
        .portfolio-section .gold-line { margin-left: auto; margin-right: auto; }

        .partner-logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 3rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        .partner-logo-item {
            font-family: 'Oswald', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: rgba(255,255,255,.2);
            letter-spacing: .15em;
            text-transform: uppercase;
            border: 1px solid rgba(255,255,255,.08);
            padding: .8rem 1.6rem;
            border-radius: 2px;
            transition: all .2s;
        }

        .partner-logo-item:hover {
            color: var(--gold);
            border-color: rgba(255,192,0,.3);
        }

        .counter-strip {
            display: flex;
            justify-content: center;
            gap: 6rem;
            margin-top: 4rem;
            padding-top: 3rem;
            border-top: 1px solid rgba(255,255,255,.06);
        }

        .counter-item { text-align: center; }

        .counter-num {
            font-family: 'Oswald', sans-serif;
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--gold);
            line-height: 1;
        }

        .counter-label {
            font-size: .78rem;
            color: var(--text-muted);
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-top: .4rem;
        }

        /* ── PRICELIST CTA ── */
        .cta-section {
            background: var(--black);
            text-align: center;
            padding: 5rem 4rem;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: 'LENSAKU';
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Oswald', sans-serif;
            font-size: 20vw;
            font-weight: 700;
            color: transparent;
            -webkit-text-stroke: 1px rgba(255,192,0,.04);
            pointer-events: none;
            user-select: none;
        }

        .cta-inner { position: relative; z-index: 1; }

        .cta-section .section-title { margin-bottom: .5rem; }

        .cta-sub {
            font-size: 1rem;
            color: var(--text-muted);
            margin-bottom: 2.5rem;
        }

        /* ── CONTACT FORM ── */
        .contact-section {
            background: var(--gray-dark);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5rem;
        }

        .contact-form { display: flex; flex-direction: column; gap: 1.2rem; }

        .form-group { display: flex; flex-direction: column; gap: .4rem; }

        .form-group label {
            font-size: .75rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .form-group input,
        .form-group textarea {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 2px;
            padding: .9rem 1.1rem;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: .95rem;
            outline: none;
            transition: border-color .2s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--gold);
        }

        .form-group textarea { resize: vertical; min-height: 130px; }

        .contact-info { display: flex; flex-direction: column; gap: 2rem; }

        .contact-info-item { display: flex; flex-direction: column; gap: .3rem; }

        .contact-info-label {
            font-size: .72rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--gold);
        }

        .contact-info-value {
            font-size: 1rem;
            color: var(--text-muted);
        }

        .contact-info-value a {
            color: var(--white);
            text-decoration: none;
            transition: color .2s;
        }

        .contact-info-value a:hover { color: var(--gold); }

        /* ── FOOTER ── */
        footer {
            background: var(--black);
            border-top: 1px solid rgba(255,192,0,.15);
            padding: 3rem 4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .footer-logo {
            font-family: 'Oswald', sans-serif;
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: .1em;
            color: var(--white);
        }

        .footer-logo span { color: var(--gold); }

        .footer-copy {
            font-size: .78rem;
            color: var(--text-muted);
        }

        .footer-socials { display: flex; gap: 1.2rem; }

        .footer-socials a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: .82rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            transition: color .2s;
        }

        .footer-socials a:hover { color: var(--gold); }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            nav { padding: 1rem 1.5rem; }
            .nav-links { display: none; }
            section { padding: 4rem 1.5rem; }
            .hero { padding: 7rem 1.5rem 4rem; }
            .hero h1 { font-size: 3.5rem; }
            .hero-stat { display: none; }
            .why-section { grid-template-columns: 1fr; gap: 3rem; }
            .services-grid { grid-template-columns: 1fr; }
            .counter-strip { gap: 2.5rem; }
            .contact-section { grid-template-columns: 1fr; gap: 3rem; }
            footer { flex-direction: column; gap: 1.5rem; text-align: center; }
        }

        /* ── FADE IN ANIMATION ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-up {
            opacity: 0;
            animation: fadeUp .7s ease forwards;
        }

        .delay-1 { animation-delay: .1s; }
        .delay-2 { animation-delay: .25s; }
        .delay-3 { animation-delay: .4s; }
        .delay-4 { animation-delay: .55s; }
    </style>
</head>
<body>

<!-- ── NAVBAR ── -->
<nav>
    <div class="nav-logo"><?= strtok($company_name, ' ') ?><span>KU</span> <?= explode(' ', $company_name)[1] ?></div>
    <ul class="nav-links">
        <li><a href="#layanan">Layanan</a></li>
        <li><a href="#kenapa">Kenapa Kami</a></li>
        <li><a href="#portofolio">Portofolio</a></li>
        <li><a href="#kontak">Kontak</a></li>
        <li><a href="<?= $pricelist ?>" target="_blank" class="nav-cta">Pricelist</a></li>
    </ul>
</nav>

<!-- ── HERO ── -->
<section class="hero">
    <p class="hero-eyebrow fade-up delay-1">Video Production Studio</p>
    <h1 class="fade-up delay-2">
        <span class="outline">LENS</span><span class="gold">AKU</span><br>
        CREATIVE
    </h1>
    <p class="hero-sub fade-up delay-3"><?= $tagline ?> — dari aftermovie hingga konten media sosial, kami siap beresin semua.</p>
    <div class="hero-buttons fade-up delay-4">
        <a href="<?= $whatsapp ?>" target="_blank" class="btn-primary">💬 Konsultasi Gratis</a>
        <a href="<?= $pricelist ?>" target="_blank" class="btn-outline">📋 Lihat Pricelist</a>
    </div>

    <div class="hero-stat">
        <div class="hero-stat-num">500+</div>
        <div class="hero-stat-label">Project Selesai</div>
    </div>
</section>

<!-- ── WHY LENSAKU ── -->
<section class="why-section" id="kenapa">
    <div>
        <p class="section-label">Kenapa Harus Lensaku?</p>
        <h2 class="section-title">Dipercaya <span class="outline">Banyak</span><br>Klien</h2>
        <div class="gold-line"></div>
        <ul class="reason-list">
            <?php foreach ($reasons as $i => $r): ?>
            <li class="reason-item">
                <span class="reason-num">0<?= $i + 1 ?></span>
                <span class="reason-text">
                    <?php if (!empty($r['bold'])): ?><strong><?= $r['bold'] ?></strong><?php endif; ?>
                    <?= $r['text'] ?>
                    <?php if (!empty($r['bold2'])): ?><strong><?= $r['bold2'] ?></strong><?php endif; ?>
                    <?php if (!empty($r['text2'])): ?> <?= $r['text2'] ?><?php endif; ?>
                    <?php if (!empty($r['bold3'])): ?> <strong><?= $r['bold3'] ?></strong><?php endif; ?>
                </span>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="why-visual">
        <div class="why-big-text">VIDEO<br>EDIT</div>
        <div class="why-card">Partner Beresin<br>Projectmu 🎬</div>
    </div>
</section>

<!-- ── LAYANAN ── -->
<section class="services-section" id="layanan">
    <p class="section-label">Apa Yang Kami Kerjakan</p>
    <h2 class="section-title">Layanan <span class="outline">Kami</span></h2>
    <div class="gold-line"></div>
    <div class="services-grid">
        <?php foreach ($services as $s): ?>
        <div class="service-card">
            <span class="service-icon"><?= $s['icon'] ?></span>
            <div class="service-title"><?= $s['title'] ?></div>
            <p class="service-desc"><?= $s['desc'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ── PORTOFOLIO ── -->
<section class="portfolio-section" id="portofolio">
    <p class="section-label">Sudah Dipercaya Oleh</p>
    <h2 class="section-title">Mitra <span class="outline">Kami</span></h2>
    <div class="gold-line"></div>

    <div class="partner-logos">
        <?php
        $partners = ['Pelajar', 'Mahasiswa', 'KKN', 'Workshop', 'Organisasi', 'Instansi'];
        foreach ($partners as $p): ?>
        <div class="partner-logo-item"><?= $p ?></div>
        <?php endforeach; ?>
    </div>

    <div class="counter-strip">
        <div class="counter-item">
            <div class="counter-num">500+</div>
            <div class="counter-label">Project Selesai</div>
        </div>
        <div class="counter-item">
            <div class="counter-num">24 Jam</div>
            <div class="counter-label">Layanan Konsultasi</div>
        </div>
        <div class="counter-item">
            <div class="counter-num">6</div>
            <div class="counter-label">Jenis Layanan</div>
        </div>
    </div>
</section>

<!-- ── PRICELIST CTA ── -->
<section class="cta-section">
    <div class="cta-inner">
        <p class="section-label">Bikin Apa Kamu Kapan Ribet?</p>
        <h2 class="section-title">MEREKA SUDAH<br><span class="outline">PARTNERAN</span></h2>
        <p class="cta-sub">Cek paket harga kami — bisa satuan atau paket lebih hemat!</p>
        <div class="hero-buttons" style="justify-content:center;">
            <a href="<?= $pricelist ?>" target="_blank" class="btn-primary">📋 Lihat Pricelist Lengkap</a>
            <a href="<?= $whatsapp ?>" target="_blank" class="btn-outline">💬 Chat Sekarang</a>
        </div>
    </div>
</section>

<!-- ── KONTAK ── -->
<section class="contact-section" id="kontak">
    <div>
        <p class="section-label">Hubungi Kami</p>
        <h2 class="section-title">Kirim<br><span class="outline">Pesan</span></h2>
        <div class="gold-line"></div>

        <div class="contact-info">
            <div class="contact-info-item">
                <span class="contact-info-label">WhatsApp</span>
                <span class="contact-info-value">
                    <a href="<?= $whatsapp ?>" target="_blank">Chat via WhatsApp →</a>
                </span>
            </div>
            <div class="contact-info-item">
                <span class="contact-info-label">Pricelist</span>
                <span class="contact-info-value">
                    <a href="<?= $pricelist ?>" target="_blank">linktr.ee/lensakupricelist →</a>
                </span>
            </div>
            <div class="contact-info-item">
                <span class="contact-info-label">Instagram</span>
                <span class="contact-info-value">
                    <a href="<?= $instagram ?>" target="_blank">@lensakucreative →</a>
                </span>
            </div>
            <div class="contact-info-item">
                <span class="contact-info-label">Jam Operasional</span>
                <span class="contact-info-value">Konsultasi 24 jam · Pengerjaan fleksibel</span>
            </div>
        </div>
    </div>

    <div>
        <?php
        // Handle form submission
        $success = false;
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name    = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
            $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
            $phone   = htmlspecialchars(trim($_POST['phone'] ?? ''), ENT_QUOTES, 'UTF-8');
            $message = htmlspecialchars(trim($_POST['message'] ?? ''), ENT_QUOTES, 'UTF-8');

            if (!$name || !$email || !$message) {
                $error = 'Mohon lengkapi semua field yang wajib diisi.';
            } else {
                $to      = 'email@lensakucreative.com'; // ganti email tujuan
                $subject = "Pesan baru dari $name via Website";
                $body    = "Nama: $name\nEmail: $email\nTelp: $phone\n\nPesan:\n$message";
                $headers = "From: noreply@lensakucreative.com\r\nReply-To: $email";
                if (mail($to, $subject, $body, $headers)) {
                    $success = true;
                } else {
                    $error = 'Gagal mengirim pesan. Silakan hubungi via WhatsApp.';
                }
            }
        }
        ?>

        <?php if ($success): ?>
        <div style="background:rgba(255,192,0,.1);border:1px solid var(--gold);border-radius:4px;padding:2rem;text-align:center;">
            <p style="font-family:'Oswald',sans-serif;font-size:1.5rem;color:var(--gold);margin-bottom:.5rem;">PESAN TERKIRIM! ✓</p>
            <p style="color:var(--text-muted);font-size:.9rem;">Kami akan segera menghubungi kamu.</p>
        </div>
        <?php else: ?>

        <?php if ($error): ?>
        <div style="background:rgba(255,80,80,.08);border:1px solid rgba(255,80,80,.3);border-radius:2px;padding:1rem 1.3rem;margin-bottom:1rem;font-size:.88rem;color:#ff6b6b;"><?= $error ?></div>
        <?php endif; ?>

        <form class="contact-form" method="POST" action="#kontak">
            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="name" placeholder="Nama kamu" required>
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" placeholder="email@kamu.com" required>
            </div>
            <div class="form-group">
                <label>No. WhatsApp</label>
                <input type="tel" name="phone" placeholder="08xxxxxxxxxx">
            </div>
            <div class="form-group">
                <label>Ceritain Projectmu *</label>
                <textarea name="message" placeholder="Jenis video, deadline, budget, dll..." required></textarea>
            </div>
            <button type="submit" class="btn-primary" style="border:none;cursor:pointer;width:fit-content;">
                Kirim Pesan →
            </button>
        </form>
        <?php endif; ?>
    </div>
</section>

<!-- ── FOOTER ── -->
<footer>
    <div class="footer-logo"><?= strtok($company_name, ' ') ?><span>KU</span> <?= explode(' ', $company_name)[1] ?></div>
    <p class="footer-copy">© <?= date('Y') ?> <?= $company_name ?>. All rights reserved.</p>
    <div class="footer-socials">
        <a href="<?= $instagram ?>" target="_blank">Instagram</a>
        <a href="<?= $whatsapp ?>" target="_blank">WhatsApp</a>
        <a href="<?= $pricelist ?>" target="_blank">Pricelist</a>
    </div>
</footer>

</body>
</html>
