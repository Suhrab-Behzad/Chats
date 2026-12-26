<?php
$services = [
    [
        'number' => '01',
        'icon' => 'bi-lightbulb',
        'title' => 'Brand & strategy',
        'description' => 'Find your focus, tell a better story, and build a brand people remember.',
        'tags' => ['Positioning', 'Identity', 'Art direction'],
    ],
    [
        'number' => '02',
        'icon' => 'bi-window',
        'title' => 'Web & digital',
        'description' => 'Thoughtful, fast digital experiences that turn first impressions into action.',
        'tags' => ['Web design', 'Development', 'E-commerce'],
    ],
    [
        'number' => '03',
        'icon' => 'bi-camera',
        'title' => 'Content & campaigns',
        'description' => 'Make a little more noise with meaningful content made for real people.',
        'tags' => ['Photography', 'Social', 'Campaigns'],
    ],
];

if (($_GET['action'] ?? '') === 'services') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: public, max-age=300');
    echo json_encode($services, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/auth.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#171815">
    <meta name="description" content="Northstar is an independent creative studio building clear brands and thoughtful digital experiences.">
    <title>Northstar Studio — Make good things matter</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #171815;
            --paper: #f6f5f0;
            --muted: #77786f;
            --lime: #d3f36b;
            --line: rgba(23, 24, 21, .13);
            --heading: "Manrope", sans-serif;
            --body: "DM Sans", sans-serif;
        }
        html { scroll-behavior: smooth; scroll-padding-top: 82px; }
        body { background: var(--paper); color: var(--ink); font-family: var(--body); }
        a { color: inherit; }
        .navbar { background: var(--ink); min-height: 78px; }
        .navbar-brand { color: #fff; font: 800 1.25rem var(--heading); letter-spacing: -.06em; }
        .navbar-brand:hover, .navbar-brand:focus { color: #fff; }
        .brand-mark { color: var(--lime); font-size: 1.45rem; vertical-align: -2px; }
        .navbar-nav .nav-link { color: rgba(255,255,255,.72); font-size: .9rem; padding: .65rem 1rem; }
        .navbar-nav .nav-link:hover, .navbar-nav .nav-link:focus { color: var(--lime); }
        .btn-lime { background: var(--lime); border: 1px solid var(--lime); border-radius: 999px; color: var(--ink); font-weight: 700; padding: .8rem 1.25rem; transition: .2s ease; }
        .btn-lime:hover { background: #e0ff8a; border-color: #e0ff8a; color: var(--ink); transform: translateY(-2px); }
        .btn-outline-light { border-radius: 999px; padding: .8rem 1.25rem; }
        .hero { background: var(--ink); color: #fff; min-height: 690px; overflow: hidden; position: relative; }
        .hero::before { background: radial-gradient(ellipse at 78% 44%, rgba(211,243,107,.12), transparent 36%); content: ""; inset: 0; pointer-events: none; position: absolute; }
        .hero-inner { min-height: 610px; position: relative; z-index: 1; }
        .eyebrow { align-items: center; color: var(--muted); display: inline-flex; font-size: .75rem; font-weight: 700; gap: .65rem; letter-spacing: .14em; text-transform: uppercase; }
        .eyebrow::before { background: var(--lime); content: ""; height: 2px; width: 24px; }
        .hero .eyebrow { color: rgba(255,255,255,.68); }
        h1, h2, h3, h4 { font-family: var(--heading); letter-spacing: -.055em; }
        .hero h1 { font-size: clamp(3.25rem, 7vw, 6.7rem); font-weight: 600; line-height: .99; max-width: 850px; }
        .hero h1 span { color: var(--lime); }
        .hero-copy { color: rgba(255,255,255,.68); font-size: 1.08rem; line-height: 1.8; max-width: 440px; }
        .hero-art { aspect-ratio: 1 / 1.05; max-height: 480px; max-width: 440px; position: relative; width: 100%; }
        .hero-photo { background: linear-gradient(180deg, rgba(23,24,21,.04), rgba(23,24,21,.35)), url("https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1000&q=85") center/cover; border-radius: 46% 46% 8px 8px; height: 88%; position: absolute; right: 4%; top: 0; width: 78%; }
        .hero-sticker { align-items: center; background: var(--lime); border-radius: 50%; color: var(--ink); display: flex; font: 700 .86rem/1.4 var(--heading); height: 126px; justify-content: center; position: absolute; right: 0; text-align: center; top: 48%; transform: rotate(10deg); width: 126px; }
        .hero-index { bottom: 0; color: rgba(255,255,255,.52); font-size: .75rem; letter-spacing: .1em; position: absolute; right: 12%; }
        .trust-strip { border-bottom: 1px solid var(--line); border-top: 1px solid var(--line); }
        .trust-note { color: var(--muted); font-size: .78rem; letter-spacing: .08em; text-transform: uppercase; }
        .trust-name { color: #52534c; font: 700 1.05rem var(--heading); letter-spacing: -.04em; }
        .section-pad { padding-bottom: 108px; padding-top: 108px; }
        .section-title { font-size: clamp(2.5rem, 4.6vw, 4.4rem); font-weight: 600; line-height: 1.08; max-width: 750px; }
        .section-intro { color: var(--muted); font-size: 1.02rem; line-height: 1.8; max-width: 470px; }
        .service-card { border-top: 1px solid var(--line); height: 100%; padding: 1.6rem 1.35rem 1.3rem 0; transition: transform .2s ease; }
        .service-card:hover { transform: translateY(-5px); }
        .service-top { align-items: center; color: var(--muted); display: flex; font-size: .8rem; justify-content: space-between; }
        .service-icon { color: var(--ink); font-size: 1.35rem; }
        .service-card h3 { font-size: 1.5rem; font-weight: 700; margin: 2.5rem 0 .75rem; }
        .service-card p { color: var(--muted); line-height: 1.75; min-height: 56px; }
        .service-tags { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1.25rem; }
        .service-tag { border: 1px solid var(--line); border-radius: 999px; color: #5f6058; font-size: .72rem; padding: .38rem .7rem; }
        .loading-card { animation: pulse 1.2s ease-in-out infinite alternate; background: #e9e8e1; border-radius: 6px; height: 245px; }
        @keyframes pulse { to { opacity: .45; } }
        .work-section { background: #eae9e2; }
        .work-card { display: block; text-decoration: none; }
        .work-image { background-position: center; background-size: cover; border-radius: 5px; overflow: hidden; position: relative; }
        .work-image::after { background: rgba(23,24,21,.08); content: ""; inset: 0; position: absolute; transition: background .25s ease; }
        .work-card:hover .work-image::after { background: rgba(23,24,21,0); }
        .work-image-one { background-image: url("https://images.unsplash.com/photo-1547887538-e3a2f32cb1cc?auto=format&fit=crop&w=1200&q=85"); aspect-ratio: 1.12 / 1; }
        .work-image-two { background-image: url("https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1200&q=85"); aspect-ratio: 1.12 / 1; }
        .work-image-three { background-image: url("https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?auto=format&fit=crop&w=1200&q=85"); aspect-ratio: 1.12 / 1; }
        .work-meta { align-items: center; display: flex; justify-content: space-between; padding-top: 1.15rem; }
        .work-meta h3 { font-size: 1.2rem; font-weight: 700; margin: 0 0 .25rem; }
        .work-meta p { color: var(--muted); font-size: .83rem; margin: 0; }
        .round-arrow { align-items: center; border: 1px solid var(--line); border-radius: 50%; display: inline-flex; height: 40px; justify-content: center; transition: .2s ease; width: 40px; }
        .work-card:hover .round-arrow { background: var(--ink); color: #fff; }
        .about-section { background: var(--ink); color: #fff; overflow: hidden; }
        .about-visual { background: url("https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=1200&q=85") center/cover; border-radius: 5px; min-height: 480px; position: relative; }
        .about-visual::after { background: linear-gradient(0deg,rgba(23,24,21,.48),transparent 50%); content: ""; inset: 0; position: absolute; }
        .about-badge { background: var(--lime); border-radius: 50%; bottom: -24px; color: var(--ink); display: grid; font: 800 1.5rem var(--heading); height: 105px; place-content: center; position: absolute; right: -20px; text-align: center; transform: rotate(9deg); width: 105px; z-index: 1; }
        .about-section .section-intro { color: rgba(255,255,255,.65); }
        .stat { border-top: 1px solid rgba(255,255,255,.2); padding-top: 1rem; }
        .stat strong { color: var(--lime); display: block; font: 600 2.2rem var(--heading); letter-spacing: -.06em; }
        .stat span { color: rgba(255,255,255,.6); font-size: .85rem; }
        .quote-mark { color: var(--lime); font: 700 4rem/1 var(--heading); }
        .quote-text { font: 500 clamp(1.5rem, 3vw, 2.45rem)/1.4 var(--heading); letter-spacing: -.04em; max-width: 850px; }
        .quote-person { align-items: center; display: flex; gap: .85rem; }
        .quote-avatar { background: url("https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80") center/cover; border-radius: 50%; height: 46px; width: 46px; }
        .quote-person strong { display: block; font-size: .9rem; }
        .quote-person span { color: var(--muted); font-size: .8rem; }
        .cta-section { background: var(--lime); }
        .cta-section .section-title { max-width: 760px; }
        .btn-dark-pill { background: var(--ink); border: 1px solid var(--ink); border-radius: 999px; color: #fff; font-weight: 700; padding: .85rem 1.3rem; }
        .btn-dark-pill:hover { background: #30312b; border-color: #30312b; color: #fff; }
        footer { background: var(--ink); color: #fff; }
        .footer-muted { color: rgba(255,255,255,.55); font-size: .85rem; }
        .footer-link { color: rgba(255,255,255,.72); font-size: .88rem; text-decoration: none; }
        .footer-link:hover { color: var(--lime); }
        .social-link { align-items: center; border: 1px solid rgba(255,255,255,.25); border-radius: 50%; color: #fff; display: inline-flex; height: 38px; justify-content: center; text-decoration: none; width: 38px; }
        .social-link:hover { background: var(--lime); border-color: var(--lime); color: var(--ink); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.16); }
        .fade-up { opacity: 0; transform: translateY(18px); transition: opacity .65s ease, transform .65s ease; }
        .fade-up.is-visible { opacity: 1; transform: translateY(0); }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            .fade-up { opacity: 1; transform: none; }
        }
        @media (max-width: 767.98px) {
            .hero { min-height: auto; }
            .hero-inner { min-height: auto; padding-bottom: 4rem; padding-top: 5rem; }
            .hero-art { margin: 3rem auto 0; max-height: 360px; max-width: 350px; }
            .section-pad { padding-bottom: 76px; padding-top: 76px; }
            .about-visual { min-height: 340px; }
            .about-badge { right: 0; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand" href="#home"><span class="brand-mark">✳</span> northstar<span class="fw-normal">.</span></a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="#services">What we do</a></li>
                    <li class="nav-item"><a class="nav-link" href="#work">Our work</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About us</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item"><span class="nav-link">Hi, <?= htmlspecialchars(currentUserName(), ENT_QUOTES, 'UTF-8') ?></span></li>
                        <li class="nav-item">
                            <form action="Logout.php" method="post" class="m-0">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                <button class="nav-link border-0 bg-transparent" type="submit">Log out</button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="Login.php">Log in</a></li>
                    <?php endif; ?>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0"><a class="btn btn-lime btn-sm px-4 py-2" href="#contact">Let's talk <i class="bi bi-arrow-up-right ms-1" aria-hidden="true"></i></a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero" id="home">
            <div class="container hero-inner d-flex align-items-center">
                <div class="row align-items-center g-4 w-100">
                    <div class="col-lg-7 py-4">
                        <p class="eyebrow mb-4">Independent creative studio</p>
                        <h1 class="mb-4">Make good<br>things <span>matter.</span></h1>
                        <p class="hero-copy mb-4">We help ambitious people build brands and digital experiences that make the world a little more interesting.</p>
                        <div class="d-flex flex-wrap gap-3">
                            <a class="btn btn-lime" href="#work">Explore our work <i class="bi bi-arrow-down-right ms-2" aria-hidden="true"></i></a>
                            <a class="btn btn-outline-light" href="#about">Meet the studio</a>
                        </div>
                    </div>
                    <div class="col-lg-5 d-none d-md-flex justify-content-center">
                        <div class="hero-art" aria-label="A bright, creative studio workspace" role="img">
                            <div class="hero-photo"></div>
                            <div class="hero-sticker">Good ideas.<br>Good people.<br>Good work.</div>
                            <span class="hero-index">EST. 2018 — WORKING EVERYWHERE</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="trust-strip py-4" aria-label="Selected clients">
            <div class="container">
                <div class="row align-items-center gy-3 text-center">
                    <div class="col-12 col-md-3 text-md-start"><span class="trust-note">A few good company names</span></div>
                    <div class="col-6 col-md-2"><span class="trust-name">goodwell</span></div>
                    <div class="col-6 col-md-2"><span class="trust-name">FIELDWORK</span></div>
                    <div class="col-6 col-md-2"><span class="trust-name">Common Era</span></div>
                    <div class="col-6 col-md-3"><span class="trust-name">Morrow®</span></div>
                </div>
            </div>
        </section>

        <section class="section-pad" id="services">
            <div class="container">
                <div class="row align-items-end gy-4 mb-5 fade-up">
                    <div class="col-lg-7">
                        <p class="eyebrow mb-3">A little bit of everything</p>
                        <h2 class="section-title mb-0">From big-picture thinking to the tiny details.</h2>
                    </div>
                    <div class="col-lg-5">
                        <p class="section-intro mb-0 ms-lg-auto">The best work happens when the whole story makes sense. We bring strategy, design, and digital together to get you there.</p>
                    </div>
                </div>
                <div class="row g-4" id="services-grid" aria-live="polite">
                    <div class="col-md-4"><div class="loading-card" aria-label="Loading services"></div></div>
                    <div class="col-md-4 d-none d-md-block"><div class="loading-card"></div></div>
                    <div class="col-md-4 d-none d-md-block"><div class="loading-card"></div></div>
                </div>
                <p class="visually-hidden" id="services-status" role="status">Loading services…</p>
            </div>
        </section>

        <section class="work-section section-pad" id="work">
            <div class="container">
                <div class="row align-items-end gy-3 mb-5 fade-up">
                    <div class="col-md-8">
                        <p class="eyebrow mb-3">A few recent favorites</p>
                        <h2 class="section-title mb-0">Good work, good people.</h2>
                    </div>
                    <div class="col-md-4 text-md-end"><a href="#contact" class="btn btn-outline-dark rounded-pill px-4 py-2">Have a project? <i class="bi bi-arrow-up-right ms-1" aria-hidden="true"></i></a></div>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4 fade-up">
                        <a class="work-card" href="#contact" aria-label="Discuss a project like Goodwell, a brand identity project">
                            <div class="work-image work-image-one"></div>
                            <div class="work-meta"><div><h3>Goodwell</h3><p>Brand identity · Packaging</p></div><span class="round-arrow"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></span></div>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-4 fade-up">
                        <a class="work-card" href="#contact" aria-label="Discuss a project like Fieldwork, a digital and campaign project">
                            <div class="work-image work-image-two"></div>
                            <div class="work-meta"><div><h3>Fieldwork</h3><p>Digital · Campaign</p></div><span class="round-arrow"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></span></div>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-4 fade-up">
                        <a class="work-card" href="#contact" aria-label="Discuss a project like Morrow, an e-commerce project">
                            <div class="work-image work-image-three"></div>
                            <div class="work-meta"><div><h3>Morrow</h3><p>Strategy · E-commerce</p></div><span class="round-arrow"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></span></div>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-section section-pad" id="about">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6 fade-up">
                        <div class="about-visual" role="img" aria-label="A sunlit studio workroom">
                            <div class="about-badge">good<br>energy</div>
                        </div>
                    </div>
                    <div class="col-lg-6 ps-lg-5 fade-up">
                        <p class="eyebrow mb-3">Small studio, big heart</p>
                        <h2 class="section-title mb-4">A creative partner in your corner.</h2>
                        <p class="section-intro mb-4">We're a close-knit crew of thinkers, makers, and detail-noticers. No layers, no egos—just a good team that cares about making the right thing, the right way.</p>
                        <div class="row g-3 mt-4">
                            <div class="col-4"><div class="stat"><strong>30+</strong><span>brands built</span></div></div>
                            <div class="col-4"><div class="stat"><strong>8</strong><span>years creating</span></div></div>
                            <div class="col-4"><div class="stat"><strong>12</strong><span>countries reached</span></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-pad">
            <div class="container fade-up">
                <p class="eyebrow mb-4">Kind words, real people</p>
                <div class="quote-mark" aria-hidden="true">“</div>
                <blockquote class="quote-text mb-4">Northstar just got it. They made the whole process feel easy and built a brand that finally feels like us.</blockquote>
                <div class="quote-person">
                    <div class="quote-avatar" role="img" aria-label="Portrait of Alex Morgan"></div>
                    <div><strong>Alex Morgan</strong><span>Founder, Goodwell</span></div>
                </div>
            </div>
        </section>

        <section class="cta-section section-pad" id="contact">
            <div class="container fade-up">
                <p class="eyebrow mb-3">Your turn</p>
                <div class="row align-items-end gy-4">
                    <div class="col-lg-8"><h2 class="section-title mb-0">Got a good thing in mind?</h2></div>
                    <div class="col-lg-4 text-lg-end"><a class="btn btn-dark-pill" href="mailto:hello@northstar.studio">Tell us about it <i class="bi bi-arrow-up-right ms-2" aria-hidden="true"></i></a></div>
                </div>
                <p class="mb-0 mt-4">Or drop us a line at <a class="fw-bold text-decoration-none" href="mailto:hello@northstar.studio">hello@northstar.studio</a></p>
            </div>
        </section>
    </main>

    <footer class="pt-5">
        <div class="container py-4">
            <div class="row gy-4 pb-5">
                <div class="col-lg-5">
                    <a class="navbar-brand" href="#home"><span class="brand-mark">✳</span> northstar<span class="fw-normal">.</span></a>
                    <p class="footer-muted mt-3 mb-0">Independent by nature. Better together.<br>Making good things matter since 2018.</p>
                </div>
                <div class="col-6 col-lg-2">
                    <p class="fw-bold mb-3">Explore</p>
                    <div class="d-flex flex-column gap-2"><a class="footer-link" href="#services">What we do</a><a class="footer-link" href="#work">Our work</a><a class="footer-link" href="#about">About us</a></div>
                </div>
                <div class="col-6 col-lg-2">
                    <p class="fw-bold mb-3">Say hello</p>
                    <a class="footer-link" href="mailto:hello@northstar.studio">Email us</a>
                </div>
                <div class="col-lg-3">
                    <p class="fw-bold mb-3">Around the internet</p>
                    <div class="d-flex gap-2">
                        <a class="social-link" href="https://www.instagram.com/" aria-label="Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a>
                        <a class="social-link" href="https://www.linkedin.com/" aria-label="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                        <a class="social-link" href="https://www.behance.net/" aria-label="Behance"><i class="bi bi-behance" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-md-row gap-2 justify-content-between py-3">
                <span class="footer-muted">© <span id="year"></span> Northstar Studio. Made with care.</span>
                <a class="footer-muted text-decoration-none" href="#home">Back to top ↑</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const servicesGrid = document.getElementById('services-grid');
        const servicesStatus = document.getElementById('services-status');
        const escapeHtml = (value) => String(value).replace(/[&<>"']/g, (character) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[character]);

        async function loadServices() {
            try {
                const response = await fetch(`${window.location.pathname}?action=services`, {
                    headers: { Accept: 'application/json' }
                });
                if (!response.ok) {
                    throw new Error(`Services request failed with status ${response.status}`);
                }
                const services = await response.json();
                if (!Array.isArray(services)) {
                    throw new Error('The services response was not a list.');
                }
                servicesGrid.innerHTML = services.map((service) => `
                    <div class="col-md-4">
                        <article class="service-card">
                            <div class="service-top"><span>${escapeHtml(service.number)}</span><i class="service-icon bi ${escapeHtml(service.icon)}" aria-hidden="true"></i></div>
                            <h3>${escapeHtml(service.title)}</h3>
                            <p>${escapeHtml(service.description)}</p>
                            <div class="service-tags">${service.tags.map((tag) => `<span class="service-tag">${escapeHtml(tag)}</span>`).join('')}</div>
                        </article>
                    </div>`).join('');
                servicesStatus.textContent = 'Services loaded.';
            } catch (error) {
                console.error('Unable to load services:', error);
                servicesGrid.innerHTML = '<div class="col-12"><p class="text-secondary mb-0">Our services are temporarily unavailable. Please <a href="mailto:hello@northstar.studio">get in touch</a> and we’ll be happy to help.</p></div>';
                servicesStatus.textContent = 'Services could not be loaded.';
            }
        }

        document.getElementById('year').textContent = new Date().getFullYear();
        loadServices();

        if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const observer = new IntersectionObserver((entries, currentObserver) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        currentObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            document.querySelectorAll('.fade-up').forEach((element) => observer.observe(element));
        } else {
            document.querySelectorAll('.fade-up').forEach((element) => element.classList.add('is-visible'));
        }
    </script>
</body>
</html>