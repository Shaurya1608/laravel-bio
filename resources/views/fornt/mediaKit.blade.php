@extends('front_layout_new.main')
@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=Playfair+Display:ital,wght@0,700;0,800;1,600&display=swap" rel="stylesheet">

<style>
/* ── DESIGN TOKENS ─────────────────────────────────── */
:root {
    --forest:        #1a4a2e;
    --forest-dark:   #0d2818;
    --forest-mid:    #235c39;
    --forest-light:  #2e7a4c;
    --gold:          #c9a84c;
    --gold-light:    #e5c97e;
    --gold-pale:     #f5edd8;
    --cream:         #faf8f3;
    --cream-2:       #f3efe6;
    --ink:           #1a1a1a;
    --ink-soft:      #3d3d3d;
    --muted:         #7a7265;
    --border:        #e4dece;
    --border-dark:   #ccc5b0;

    --font-display:  'Playfair Display', 'Cormorant Garamond', Georgia, serif;
    --font-serif:    'Cormorant Garamond', Georgia, serif;
    --font-body:     'DM Sans', system-ui, sans-serif;

    --radius-sm:  6px;
    --radius-md:  12px;
    --radius-lg:  20px;
    --radius-xl:  28px;

    --shadow-sm:  0 2px 8px rgba(26,74,46,0.08);
    --shadow-md:  0 8px 24px rgba(26,74,46,0.12);
    --shadow-lg:  0 20px 48px rgba(26,74,46,0.16);
    --shadow-xl:  0 32px 64px rgba(26,74,46,0.22);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body { font-family: var(--font-body); color: var(--ink); }

/* ── HERO ───────────────────────────────────────────── */
.mk-hero {
    background: var(--forest-dark);
    position: relative;
    overflow: hidden;
    padding: 7rem 0 5.5rem;
    isolation: isolate;
}

/* bokeh circles */
.mk-hero::before,
.mk-hero::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}
.mk-hero::before {
    width: 600px; height: 600px;
    top: -200px; left: -150px;
    background: radial-gradient(circle, rgba(201,168,76,0.14) 0%, transparent 70%);
}
.mk-hero::after {
    width: 500px; height: 500px;
    bottom: -200px; right: -100px;
    background: radial-gradient(circle, rgba(46,122,76,0.25) 0%, transparent 65%);
}

.hero-noise {
    position: absolute; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23n)' opacity='0.035'/%3E%3C/svg%3E");
    pointer-events: none;
    opacity: 0.6;
}

.hero-rule {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
    background-size: 72px 72px;
    pointer-events: none;
}

.hero-inner {
    position: relative;
    z-index: 2;
    max-width: 860px;
    margin: 0 auto;
    padding: 0 1.5rem;
    text-align: center;
}

.hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(201,168,76,0.15);
    border: 1px solid rgba(201,168,76,0.3);
    border-radius: 100px;
    padding: 0.3rem 1rem;
    font-family: var(--font-body);
    font-size: 0.65rem;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--gold-light);
    margin-bottom: 1.75rem;
    animation: fadeUp 0.7s ease both;
}
.hero-eyebrow span { width: 5px; height: 5px; border-radius: 50%; background: var(--gold); display: block; }

.hero-title {
    font-family: var(--font-display);
    font-size: clamp(2.6rem, 6vw, 4.2rem);
    font-weight: 800;
    color: #fff;
    line-height: 1.12;
    letter-spacing: -0.02em;
    margin-bottom: 1.5rem;
    animation: fadeUp 0.7s 0.1s ease both;
}
.hero-title em {
    font-style: italic;
    color: var(--gold-light);
}

.hero-divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.8rem;
    margin: 0 auto 1.75rem;
    animation: fadeUp 0.7s 0.2s ease both;
}
.hero-divider::before,
.hero-divider::after {
    content: '';
    flex: 1;
    max-width: 80px;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(201,168,76,0.5));
}
.hero-divider::after { transform: rotate(180deg); }
.hero-divider-gem {
    width: 8px; height: 8px;
    background: var(--gold);
    transform: rotate(45deg);
    border-radius: 2px;
}

.hero-desc {
    font-family: var(--font-body);
    font-size: 1.05rem;
    font-weight: 300;
    color: rgba(255,255,255,0.68);
    line-height: 1.75;
    max-width: 520px;
    margin: 0 auto 2.5rem;
    animation: fadeUp 0.7s 0.3s ease both;
}

.hero-hint {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 100px;
    padding: 0.5rem 1.2rem;
    font-size: 0.78rem;
    color: rgba(255,255,255,0.6);
    animation: fadeUp 0.7s 0.4s ease both;
    backdrop-filter: blur(8px);
}
.hero-hint svg { color: var(--gold); flex-shrink: 0; }

/* ── SECTIONS ───────────────────────────────────────── */
.mk-sec {
    padding: 5.5rem 0;
}
.mk-sec-cream { background: var(--cream); }
.mk-sec-white { background: #fff; }

.mk-container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* Section header */
.sec-header {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    margin-bottom: 3.5rem;
    position: relative;
    padding-left: 1.5rem;
}
.sec-header::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: linear-gradient(180deg, var(--gold), transparent);
    border-radius: 4px;
}

.sec-num {
    font-family: var(--font-body);
    font-size: 0.62rem;
    font-weight: 700;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 0.25rem;
}
.sec-title {
    font-family: var(--font-display);
    font-size: clamp(1.5rem, 3vw, 2.1rem);
    font-weight: 700;
    color: var(--forest-dark);
    line-height: 1.2;
    letter-spacing: -0.02em;
}
.sec-title em { font-style: italic; color: var(--forest-mid); }
.sec-sub {
    font-size: 0.875rem;
    color: var(--muted);
    line-height: 1.65;
    max-width: 500px;
    font-weight: 400;
    margin-top: 0.5rem;
}

/* ── MEDIA CARD ─────────────────────────────────────── */
.media-card {
    background: #fff;
    border-radius: var(--radius-md);
    overflow: hidden;
    border: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    position: relative;
    transition: transform 0.3s cubic-bezier(.22,.68,0,1.2), box-shadow 0.3s ease, border-color 0.3s ease;
    will-change: transform;
}
.media-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-lg);
    border-color: var(--gold);
}

/* Thumb */
.card-thumb {
    width: 100%;
    aspect-ratio: 4/3;
    overflow: hidden;
    background: linear-gradient(135deg, #e8f4ee 0%, #d0e9db 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    flex-shrink: 0;
}
.card-thumb img {
    width: 100%; height: 100%;
    object-fit: contain;
    display: block;
    transition: transform 0.45s cubic-bezier(.22,.68,0,1.15);
}
.media-card:hover .card-thumb img { transform: scale(1.07); }

/* Thumb overlay on hover */
.thumb-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(13,40,24,0.55) 0%, transparent 50%);
    opacity: 0;
    transition: opacity 0.3s;
    pointer-events: none;
}
.media-card:hover .thumb-overlay { opacity: 1; }

/* Download pill */
.dl-pill {
    position: absolute;
    bottom: 10px; right: 10px;
    background: var(--gold);
    color: var(--forest-dark);
    font-family: var(--font-body);
    font-size: 0.62rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    padding: 5px 12px;
    border-radius: 100px;
    display: flex;
    align-items: center;
    gap: 4px;
    opacity: 0;
    transform: translateY(8px);
    transition: opacity 0.25s, transform 0.25s;
    text-decoration: none;
    z-index: 5;
    pointer-events: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}
.media-card:hover .dl-pill {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
}
.dl-pill svg { width: 10px; height: 10px; }

/* Fallback icon */
.thumb-icon {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    position: absolute;
    inset: 0;
    pointer-events: none;
}
.thumb-icon svg { opacity: 0.45; }

/* Card footer */
.card-foot {
    padding: 0.75rem 1rem;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    background: #fff;
}
.card-badge {
    font-family: var(--font-body);
    font-size: 0.58rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--muted);
    background: var(--cream-2);
    border: 1px solid var(--border);
    padding: 3px 8px;
    border-radius: 100px;
    white-space: nowrap;
}
.card-save {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 13px;
    background: var(--forest);
    color: #fff;
    border-radius: var(--radius-sm);
    font-family: var(--font-body);
    font-size: 0.62rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    text-decoration: none;
    border: 1.5px solid var(--forest);
    transition: background 0.2s, color 0.2s, border-color 0.2s;
    white-space: nowrap;
}
.card-save:hover {
    background: transparent;
    color: var(--forest);
}
.card-save svg { width: 10px; height: 10px; }

/* ── CARD GRID ──────────────────────────────────────── */
.card-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.25rem;
}
@media (min-width: 640px)  { .card-grid { grid-template-columns: repeat(3, 1fr); } }
@media (min-width: 900px)  { .card-grid { grid-template-columns: repeat(4, 1fr); } }
@media (min-width: 1200px) { .card-grid { grid-template-columns: repeat(5, 1fr); gap: 1.5rem; } }

/* ── BROCHURE CARD ──────────────────────────────────── */
.brochure-wrap {
    display: grid;
    grid-template-columns: 1fr 1.6fr;
    background: linear-gradient(135deg, var(--forest-dark) 0%, var(--forest-mid) 100%);
    border-radius: var(--radius-xl);
    overflow: hidden;
    border: 1px solid rgba(201,168,76,0.25);
    box-shadow: var(--shadow-xl);
    min-height: 320px;
    transition: box-shadow 0.35s;
}
.brochure-wrap:hover { box-shadow: 0 40px 80px rgba(13,40,24,0.35); }

.bc-visual {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(201,168,76,0.12), rgba(201,168,76,0.03));
}
.bc-visual img {
    width: 100%; height: 100%;
    object-fit: cover;
    opacity: 0.9;
    transition: opacity 0.4s, transform 0.5s;
}
.brochure-wrap:hover .bc-visual img { opacity: 1; transform: scale(1.04); }

.bc-visual-icon {
    position: absolute;
    inset: 0;
    display: flex; align-items: center; justify-content: center;
    pointer-events: none;
}

.bc-body {
    padding: 3rem 2.5rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 1.1rem;
}
.bc-tag {
    font-family: var(--font-body);
    font-size: 0.62rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.18em;
    color: var(--gold-light);
    display: flex; align-items: center; gap: 0.5rem;
}
.bc-tag::before {
    content: '';
    width: 20px; height: 1px;
    background: var(--gold);
}
.bc-title {
    font-family: var(--font-display);
    font-size: clamp(1.5rem, 3vw, 2rem);
    color: #fff;
    font-weight: 700;
    line-height: 1.2;
    letter-spacing: -0.02em;
}
.bc-title em { font-style: italic; color: var(--gold-light); }
.bc-desc {
    color: rgba(255,255,255,0.65);
    font-size: 0.875rem;
    line-height: 1.75;
    font-weight: 300;
}
.bc-divider {
    width: 40px; height: 1px;
    background: rgba(201,168,76,0.4);
}
.bc-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 0.5rem;
}

/* Buttons */
.btn-gold {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 0.6rem 1.4rem;
    background: var(--gold);
    border: 1.5px solid var(--gold);
    color: var(--forest-dark);
    border-radius: var(--radius-sm);
    font-family: var(--font-body);
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    text-decoration: none;
    transition: background 0.2s, border-color 0.2s, transform 0.15s;
}
.btn-gold:hover { background: var(--gold-light); border-color: var(--gold-light); transform: translateY(-1px); }
.btn-gold svg { width: 12px; height: 12px; }

.btn-ghost {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 0.6rem 1.4rem;
    background: transparent;
    border: 1.5px solid rgba(255,255,255,0.28);
    color: #fff;
    border-radius: var(--radius-sm);
    font-family: var(--font-body);
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    text-decoration: none;
    transition: border-color 0.2s, background 0.2s, transform 0.15s;
}
.btn-ghost:hover { border-color: rgba(255,255,255,0.7); background: rgba(255,255,255,0.06); transform: translateY(-1px); }
.btn-ghost svg { width: 12px; height: 12px; }

/* ── SECTION DIVIDER ────────────────────────────────── */
.sec-divider {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 2rem;
}
.sec-divider hr {
    border: none;
    border-top: 1px solid var(--border);
}

/* ── ANIMATIONS ─────────────────────────────────────── */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ─────────────────────────────────────── */
@media (max-width: 768px) {
    .mk-hero { padding: 5rem 0 4rem; }
    .hero-title { font-size: 2.2rem; }
    .mk-sec { padding: 4rem 0; }
    .mk-container { padding: 0 1.25rem; }
    .brochure-wrap { grid-template-columns: 1fr; }
    .bc-visual { min-height: 200px; }
    .bc-body { padding: 2rem 1.5rem; }
    .sec-header { margin-bottom: 2.5rem; }
}
</style>

{{-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ --}}
<section class="mk-hero">
    <div class="hero-noise"></div>
    <div class="hero-rule"></div>

    <div class="hero-inner">

        <h1 class="hero-title">
            BioAgriNext 2026<br>
            <em>Media Kit</em>
        </h1>

        <div class="hero-divider">
            <div class="hero-divider-gem"></div>
        </div>

        <p class="hero-desc">
            Official graphics, banners &amp; logos for sponsors, partners,
            exhibitors, delegates and speakers.
        </p>

        <div class="hero-hint">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 3v12M8 11l4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
            </svg>
            Click any image to open &amp; download a high-resolution file
        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════
     SECTION 1 — LOGOS & BANNERS
═══════════════════════════════════════ --}}
<section class="mk-sec mk-sec-white">
    <div class="mk-container">

        <div class="sec-header">
            <span class="sec-num">Section 01</span>
            <h2 class="sec-title">Website Banners <em>&amp;</em> Logos</h2>
            <p class="sec-sub">For Sponsors, Partners, Exhibitors, Delegates and Speakers use.</p>
        </div>

        @php
        $logos = [
            ['f'=>'BioAgri Logo-01.png',                'ext'=>'PNG'],
            ['f'=>'BioAgri Logo-02.png',                'ext'=>'PNG'],
            ['f'=>'BioAgri Logo-03.png',                'ext'=>'PNG'],
            ['f'=>'BioAgri Logo-04.png',                'ext'=>'PNG'],
            ['f'=>'Hero section UI Main logo image.png','ext'=>'PNG'],
            ['f'=>'Logo with powered by.png',           'ext'=>'PNG'],
            ['f'=>'Snail Integral New Logo-01.png',     'ext'=>'PNG'],
            ['f'=>'Snail Integral New Logo-02.png',     'ext'=>'PNG'],
            ['f'=>'Snail Integral New Logo-03.png',     'ext'=>'PNG'],
            ['f'=>'Snail Integral New Logo-04.png',     'ext'=>'PNG'],
            ['f'=>'Snail Integral New Logo-05.png',     'ext'=>'PNG'],
            ['f'=>'Snail Integral New Logo-06.png',     'ext'=>'PNG'],
            ['f'=>'Snail Integral New Logo-07.png',     'ext'=>'PNG'],
            ['f'=>'Snail Integral New Logo-08.png',     'ext'=>'PNG'],
            ['f'=>'Snail Integral New Logo-09.png',     'ext'=>'PNG'],
            ['f'=>'Updated Email Banner.jpg',           'ext'=>'JPG'],
            ['f'=>'Updated Website banners-01.jpg',     'ext'=>'JPG'],
            ['f'=>'Updated Website banners-02.jpg',     'ext'=>'JPG'],
            ['f'=>'Updated Whatsapp banners.jpg',       'ext'=>'JPG'],
        ];
        @endphp

        <div class="card-grid">
            @foreach($logos as $item)
            <div class="media-card">
                <a href="assets/media/logo/{{ $item['f'] }}" target="_blank" class="block" style="display:block;">
                    <div class="card-thumb">
                        <img src="assets/media/logo/{{ $item['f'] }}" alt="" loading="lazy"
                             onerror="this.style.display='none'">
                        <div class="thumb-overlay"></div>
                        <div class="thumb-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="#1a4a2e" stroke-width="1.3" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="m21 15-5-5L5 21"/>
                            </svg>
                        </div>
                    </div>
                </a>
                <div class="card-foot">
                    <a href="assets/media/logo/{{ $item['f'] }}" download class="card-save">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M12 3v12M8 11l4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                        </svg>
                        Download
                    </a>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════
     SECTION 2 — SOCIAL MEDIA GRAPHICS
═══════════════════════════════════════ --}}
<section class="mk-sec mk-sec-cream">
    <div class="mk-container">

        <div class="sec-header">
            <span class="sec-num">Section 02</span>
            <h2 class="sec-title">Social Media <em>Graphic Templates</em></h2>
            <p class="sec-sub">Ready-to-post templates for LinkedIn, Instagram, Facebook &amp; more.</p>
        </div>

        @php
        $graphics = [
            'Media Kit Material-01.jpg',
            'Media Kit Material-02.jpg',
            'Media Kit Material-03.jpg',
            'Media Kit Material-04.jpg',
            'Media Kit Material-05.jpg',
            'Media Kit Material-06.jpg',
            'Media Kit Material-07.jpg',
            'Media Kit Material-08.jpg',
            'Media Kit Material-09.jpg',
            'Media Kit Material-10.jpg',
            'Media Kit Material-11.jpg',
            'Media Kit Material-12.jpg',
            'Media Kit Material-13.jpg',
            'Media Kit Material-14.jpg',
            'Media Kit Material-15.jpg',
            'Media Kit Material-16.jpg',
            'Media Kit Material-17.jpg',
        ];
        @endphp

        <div class="card-grid">
            @foreach($graphics as $file)
            <div class="media-card">
                <a href="assets/media/graphic/{{ $file }}" target="_blank" style="display:block;">
                    <div class="card-thumb">
                        <img src="assets/media/graphic/{{ $file }}" alt="" loading="lazy"
                             onerror="this.style.display='none'">
                        <div class="thumb-overlay"></div>
                        <div class="thumb-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="#1a4a2e" stroke-width="1.3" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="m21 15-5-5L5 21"/>
                            </svg>
                        </div>
                    </div>
                </a>
                <div class="card-foot">
                    <a href="assets/media/graphic/{{ $file }}" download class="card-save">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M12 3v12M8 11l4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                        </svg>
                        Download
                    </a>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════
     SECTION 3 — BROCHURE
═══════════════════════════════════════ --}}
<section class="mk-sec mk-sec-white">
    <div class="mk-container">

        <div class="sec-header">
            <span class="sec-num">Section 03</span>
            <h2 class="sec-title">Official <em>Brochure</em></h2>
            <p class="sec-sub">
                Official event brochure — programme, exhibitor info, sponsorship packages and venue guide.
            </p>
        </div>

        <div class="brochure-wrap">
            <div class="bc-visual">
                <img src="assets/media/BioAgriNext2026-Brochure-cover.jpg"
                     alt="Brochure Cover"
                     onerror="this.style.display='none'">
                <div class="bc-visual-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="none"
                         stroke="rgba(201,168,76,0.4)" stroke-width="1.1" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                </div>
            </div>

            <div class="bc-body">
                <span class="bc-tag">PDF · Official Document</span>

                <h3 class="bc-title">
                    BioAgriNext 2026<br>
                    <em>Official Brochure</em>
                </h3>

                <div class="bc-divider"></div>

                <p class="bc-desc">
                    Programme schedule, speaker highlights, exhibition floor plan,
                    sponsorship packages, registration information, and full venue details —
                    everything you need in one document.
                </p>

                <div class="bc-actions">
                    <a href="assets/media/BioAgriNext2026 Brochure.pdf" download class="btn-ghost">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 3v12M8 11l4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                        </svg>
                        Download PDF
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection