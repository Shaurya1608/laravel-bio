@extends('front_layout_new.main')
@section('content')
<style>
/* ── SPONSOR FLEX TIERS (replaces inline style="display:flex" on sponsor-tier) ── */
/* Add these rules inside your existing <style> block, after the existing #sponsors rules */

/* ── SPONSOR FLEX TIERS ── */
.sponsor-tier--flex {
  display: flex;
  flex-wrap: wrap;
  gap: 16px;
  justify-content: center;
  align-items: flex-start;
  margin-bottom: 10px;
}

.sponsor-subtier {
  flex: 1 1 150px;
  min-width: 150px;
  max-width: 300px;
  text-align: center;
}

.sponsor-subtier--wide {
  flex: 2 1 300px;
  min-width: 280px;
  max-width: 500px;
}

.sponsor-subtier h3 {
  margin-bottom: 1rem;
  text-align: center;
  font-size: 0.72rem;
  font-weight: 700 !important;
  text-transform: uppercase;
  letter-spacing: 0.14em;
  color: #000;
}

.sponsor-subtier .sponsor-logos {
  justify-content: center;
}

/* Mobile */
@media (max-width: 600px) {
  .sponsor-tier--flex {
    flex-direction: column;
    align-items: center;
  }
  .sponsor-subtier,
  .sponsor-subtier--wide {
    width: 100%;
    min-width: unset;
    max-width: 100%;
    flex: unset;
  }
}
/* ── ROOT & RESET ── */
:root {
  --forest: #1a4d2e;
  --forest-dark: #0f2d1a;
  --leaf: #4caf50;
  --gold: #c8960c;
  --gold-light: #f0c040;
  --earth: #8B4513;
  --earth-dark: #6B3410;
  --grey-bg: #f3f4f6;
  --text-dark: #1a1a1a;
  --text-muted: #6b7280;
}
* { font-family: ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji" !important; box-sizing: border-box; }

/* ── SECTION COMMON ── */
section { padding: 60px 20px; }
.container { max-width: 1200px; margin: 0 auto; }
.section-title { text-align: center; margin-bottom: 40px; }
.section-title h2 { font-size: clamp(1.6rem, 3vw, 2.4rem); color: var(--forest); font-weight: 700; }
.gold-line { width: 80px; height: 4px; background: var(--gold); border-radius: 2px; margin: 12px auto 0; }

/* ── HERO ── */
#hero { min-height: 100vh; display: flex; align-items: center; position: relative; overflow: hidden; padding: 0; }
.hero-inner { display: flex; min-height: 480px; overflow: hidden; width: 100%; }
.hero-left { background: #1a3a1f; color: #fff;padding-top:5rem!important; width: 40%; min-width: 280px; padding: 3rem; display: flex; flex-direction: column; gap: 16px; }
.hero-right { position: relative; overflow: hidden; min-height: 340px; }
.hero-right img { width: 100%; height: 100%; object-fit: fill; object-position: center top; display: block; }
.hero-right-overlay { position: absolute; inset: 0; background: linear-gradient(to right, rgba(26,58,31,0.2) 0%, transparent 35%); pointer-events: none; }
.logo-responsive { height: auto; max-width: 100%; display: block; }
.hero-tagline { font-family: 'Playfair Display', Georgia, serif; font-style: italic; font-size: clamp(32px, 4vw, 50px); font-weight: 700; color: #ffff00; line-height: 1.15; }
.hero-desc { font-size: 12px; color: #c8e0c8; line-height: 1.65; }
.hero-teaser { background: #2a5a2f; border-radius: 6px; padding: 12px 14px; margin-top: auto; }
.hero-teaser-sub { font-size: 11px; color: #90c890; margin-bottom: 4px; }
.hero-teaser-title { font-family: 'Playfair Display', Georgia, serif; font-style: italic; font-size: 18px; font-weight: 700; color: #ffff00; }
.hero-teaser-location { display: flex; align-items: center; gap: 5px; font-size: 13px; color: #ffff00; font-weight: 600; margin-top: 5px; }

/* ── QR STRIP ── */
.qr-strip { display: flex; align-items: center; border-radius: 8px; overflow: hidden; max-width: 700px; background: #fff; margin: 2rem auto;width:max-content;text-align:center; }
.qr-strip-img { background: #fff; border: 13px solid #42210b; flex-shrink: 0; margin-right: 3px; }
.qr-strip-img img { width: 130px; height: 130px; display: block; object-fit: cover; }
.qr-strip-text { background: #1a3a1f; flex: 1; display: flex; align-items: center; gap: 16px; padding: 10px 28px; height: 100%; }
.qr-strip-text p { margin: 0; font-size: clamp(18px, 2.5vw, 28px); font-weight: 900; color: #fff; letter-spacing: 0.03em; text-transform: uppercase; line-height: 1.1; }
.qr-strip-text small { display: block; margin-top: 4px; font-size: clamp(11px, 1.5vw, 15px); font-weight: 800; color: #ffff00; letter-spacing: 0.06em; text-transform: uppercase; }

/* ── SUMMARY ── */
#summary { background: var(--forest); color: #fff; }
#summary .section-title h2 { color: #fff; }
#summary p { font-size: 1rem; line-height: 1.85; color: rgba(255,255,255,0.9); margin-bottom: 16px; }
#summary strong { color: var(--gold-light); }

/* ── GALLERY ── */
#gallery { padding: 40px 0 0; }
.gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 8px; }
.gallery-item { aspect-ratio: 4/3; overflow: hidden; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.07); display: flex; align-items: center; justify-content: center; }
.gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
.gallery-item:hover img { transform: scale(1.05); }
.gallery-placeholder { color: rgba(255,255,255,0.3); font-size: 0.72rem; text-align: center; padding: 12px; }

/* ── SPEAKERS ── */
#speakers { background: #fff; }
#speakers .section-title h2 { color: #1b3e24; }
.speakers-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(148px, 1fr)); gap: 20px; }
.speaker-card { text-align: center; border-radius: 12px; padding: 18px 10px 14px; border: 1px solid transparent; }
.speaker-card img { width: 82px; height: 94px; object-fit: cover; border-radius: 8px; margin: 0 auto 10px; display: block; border: 3px solid #fff; background: #e5e7eb; }
.speaker-card h4 { font-size: 0.73rem; font-weight: 700; color: #111; margin-bottom: 4px; line-height: 1.3; }
.speaker-card p { font-size: 0.68rem; color: #374151; line-height: 1.4; }

/* ── SPONSORS ── */
#sponsors { background: #f7f7f7; }
#sponsors .section-title h2 { color: #183b21; }
.sponsor-tier { margin-bottom: 10px; }
.sponsor-tier h3 { text-align: center; font-size: 0.72rem; font-weight: 700 !important; text-transform: uppercase; letter-spacing: 0.14em; color: #000; margin-bottom: 16px; }
.sponsor-logos { display: flex; flex-wrap: wrap; justify-content: center; gap: 14px; align-items: center; }
.sponsor-logos.mt-3 { margin-top: 1rem !important; }
.sponsor-logo-box { height: 76px; min-width: 150px; max-width: 190px; flex: 0 1 170px; background: #fff; border: 2px dashed #e5e7eb; border-radius: 10px; display: flex; align-items: center; justify-content: center; padding: 10px; transition: border-color 0.2s, box-shadow 0.2s; }
.sponsor-logo-box:hover { border-color: rgba(26,77,46,0.3); box-shadow: 0 4px 12px rgba(26,77,46,0.08); }
.sponsor-logo-box img { max-width: 100%; max-height: 52px; object-fit: contain; }
.sponsor-logo-box.tall { height: 96px; }
.sponsor-logo-box.tall img { max-height: 72px; }

/* ── ABOUT ── */
#about { background: #fff; }
#about .section-title h2 { color: #204e2d; font-size: 1.5rem; }
.about-grid { display: grid; grid-template-columns: 7fr 5fr; gap: 48px; align-items: center; }
.about-text p { font-size: 1rem; line-height: 1.85; color: #374151; margin-bottom: 16px; }
.about-imgs { display: flex; flex-direction: column; gap: 12px; }
.about-img-wrap { border-radius: 12px; overflow: hidden; box-shadow: 0 10px 32px rgba(26,77,46,0.12); position: relative; }
.about-img-wrap img { width: 100%; height: 220px; object-fit: cover; display: block; transition: transform 0.5s ease; }
.about-img-wrap:hover img { transform: scale(1.04); }

/* ── OBJECTIVES ── */
#objectives { background: #f7f7f7; }
#objectives .section-title h2 { color: #204e2d; font-size: 1.5rem; }
.objectives-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.obj-card { background: #fff; border-radius: 12px; padding: 28px; border-top: 4px solid transparent; transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
.obj-card:hover { border-color: var(--forest); box-shadow: 0 8px 28px rgba(26,77,46,0.1); transform: translateY(-2px); }
.obj-icon { width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 16px; }
.obj-card h3 { font-size: 1rem; font-weight: 700; color: var(--text-dark); margin-bottom: 8px; }
.obj-card p { font-size: 0.875rem; color: var(--text-muted); line-height: 1.65; }
.core-mission { grid-column: 1 / -1; background: #fff; border: 2px solid var(--gold); border-radius: 12px; padding: 28px; position: relative; max-width: 700px; margin: 0 auto; width: 100%; }
.core-mission::before { content: 'Core Mission'; position: absolute; top: -1px; right: 20px; background: var(--gold); color: #fff; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; padding: 4px 12px; border-radius: 0 0 6px 6px; }
.core-mission-inner { display: flex; align-items: center; gap: 24px; }
.core-mission-icon { flex-shrink: 0; width: 60px; height: 60px; background: rgba(200,150,12,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.core-mission h3 { font-size: 1.2rem; color: #204e2d; margin-bottom: 6px; font-weight: 700; }
.core-mission p { font-size: 0.9rem; color: #374151; }

/* ── CONFERENCE ── */
#conference { background: #0a0f0a; position: relative; overflow: hidden; padding: 80px 20px; }
#conference::before { content: ''; position: absolute; inset: 0; background: url('https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=1920') center/cover no-repeat; opacity: 0.25; }
#conference .section-title h2 { color: #fff; font-size: 2rem; }
#conference .gold-line { display: block; }
.conference-grid { position: relative; z-index: 1; display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; max-width: 1100px; margin: 0 auto; }
.conf-card { background: rgba(245,245,240,0.96); border-radius: 16px; padding: 36px 32px; transition: transform 0.3s, box-shadow 0.3s; }
.conf-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
.conf-icon { width: 56px; height: 56px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; }
.conf-icon.forest { background: #1a4d2e; }
.conf-icon.leaf { background: #2d7a3a; }
.conf-icon.earth { background: #7a5c1e; }
.conf-card h3 { font-size: 1.2rem; font-weight: 700; color: #111; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e0e0e0; line-height: 1.4; }
.conf-list { list-style: none; padding: 0; margin: 0; }
.conf-list li { display: flex; align-items: flex-start; gap: 10px; padding: 7px 0; font-size: 0.9rem; color: #374151; line-height: 1.5; }
.conf-list li::before { content: ''; width: 8px; height: 8px; background: #c8960c; border-radius: 50%; flex-shrink: 0; margin-top: 5px; }

/* ── ORGANIZER ── */
#organizer { background: #fff; }
#organizer .section-title h2 { color: #204e2d; font-size: 1.5rem; }
.organizer-intro { text-align: center; max-width: 860px; margin: 0 auto 48px; font-size: 1rem; line-height: 1.9; color: #374151; }
.organizer-intro .brand { color: #38a261; font-weight: 800; }
.services-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
.service-box { padding: 28px 24px; background: #f5f5f5; border-radius: 12px; transition: background 0.2s, box-shadow 0.2s, transform 0.2s; }
.service-box:hover { background: #fff; box-shadow: 0 8px 24px rgba(0,0,0,0.08); transform: translateY(-2px); }
.service-box svg { display: block; margin-bottom: 16px; }
.service-box h4 { font-size: 1rem; font-weight: 700; color: var(--text-dark); margin-bottom: 10px; line-height: 1.4; }
.service-box p { font-size: 0.82rem; color: #6b7280; line-height: 1.65; }
.initiatives-box { background: rgba(26,77,46,0.05); border-radius: 16px; padding: 32px; text-align: center; }
.initiatives-box h4 { font-size: 1.05rem; font-weight: 700; color: #2a5e50; margin-bottom: 20px; }
.initiatives-pills { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
.pill { padding: 10px 24px; background: #fff; border-radius: 100px; font-size: 0.875rem; font-weight: 500; color: #374151; border: 1px solid #e5e7eb; transition: border-color 0.2s, color 0.2s; cursor: default; }
.pill:hover { border-color: var(--forest); color: var(--forest); }

/* ── CONTACT ── */
#contact { background: #f3f4f6; }
#contact .section-title h2 { color: #204e2d; font-size: 1.5rem; }
.contact-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 40px; }
.contact-card { background: #fff; border-radius: 16px; padding: 32px 28px 28px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); text-align: center; transition: box-shadow 0.2s; }
.contact-card:hover { box-shadow: 0 8px 28px rgba(26,77,46,0.1); }
.contact-avatar { width: 90px; height: 90px; border-radius: 50%; overflow: hidden; margin: 0 auto 20px; background: #e5e7eb; border: 3px solid #f3f4f6; }
.contact-avatar img { width: 100%; height: 100%; object-fit: cover; }
.contact-card h3 { font-size: 1.05rem; font-weight: 700; color: #111827; margin-bottom: 4px; }
.contact-role { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.1em; color: #1a4d2e; font-weight: 600; margin-bottom: 20px; }
.contact-detail { display: flex; align-items: flex-start; gap: 10px; text-align: left; margin-bottom: 10px; font-size: 0.82rem; color: #4b5563; padding: 0 4px; }
.contact-detail svg { flex-shrink: 0; color: #9ca3af; margin-top: 2px; }
.contact-detail a { color: inherit; text-decoration: none; }
.contact-detail a:hover { color: #1a4d2e; }
.contact-qr { margin-top: 20px; padding-top: 16px; border-top: 1px solid #f3f4f6; display: flex; justify-content: center; }
.contact-qr img { width: 90px; height: 90px; object-fit: contain; border-radius: 8px; }
.office-box { background: #1a4d2e; color: #fff; border-radius: 16px; padding: 44px 52px; display: grid; grid-template-columns: 1.2fr 1fr; gap: 48px; align-items: flex-start; }
.office-box h3 { font-size: 1.2rem; font-weight: 700; color: #fff; margin-bottom: 20px; }
.office-item { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 14px; font-size: 0.88rem; color: rgba(255,255,255,0.9); line-height: 1.6; }
.office-item svg { color: #c8960c; flex-shrink: 0; margin-top: 2px; }
.office-item a { color: rgba(255,255,255,0.9); text-decoration: none; }
.office-item a:hover { color: #fff; }
.visit-divider { border-left: 1px solid rgba(255,255,255,0.2); padding-left: 48px; }
.office-link { display: flex; align-items: center; gap: 12px; color: rgba(255,255,255,0.9); text-decoration: none; font-size: 0.88rem; margin-bottom: 14px; transition: color 0.2s; }
.office-link:hover { color: #fff; }
.office-link svg { color: #c8960c; flex-shrink: 0; }

/* ── FOOTER ── */
footer { background: var(--forest-dark); color: rgba(255,255,255,0.6); text-align: center; padding: 32px 20px; font-size: 0.85rem; }
footer strong { color: rgba(255,255,255,0.9); }
footer a { color: rgba(255,255,255,0.6); text-decoration: none; }
.hashtag { display: inline-block; margin-top: 8px; color: var(--gold-light); font-weight: 700; letter-spacing: 0.06em; font-size: 1rem; }

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
  .services-grid { grid-template-columns: repeat(2, 1fr); }
  .conference-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 900px) {
  .hero-left { width: 50%; padding: 2rem; }
  .about-grid { grid-template-columns: 1fr; }
  .objectives-grid { grid-template-columns: repeat(2, 1fr); }
  .contact-grid { grid-template-columns: 1fr; }
  .office-box { grid-template-columns: 1fr; gap: 28px; padding: 28px 24px; }
  .visit-divider { border-left: none; border-top: 1px solid rgba(255,255,255,0.2); padding-left: 0; padding-top: 24px; }
}
@media (max-width: 768px) {
  section { padding: 40px 16px; }
  .hero-inner { flex-direction: column; }
  .hero-left { width: 100%; min-width: unset; }
  .hero-right { min-height: 220px; }
  .conference-grid { grid-template-columns: 1fr; }
  .services-grid { grid-template-columns: 1fr; }
  .sponsor-tier[style*="display: flex"] { flex-direction: column; align-items: center !important; }
  .sponsor-tier[style*="display: flex"] > div { width: 100% !important; flex: unset !important; }
  .qr-strip { flex-direction: column; max-width: 100%; border-radius: 0; }
  .qr-strip-img { margin-right: 0; margin-bottom: 0; }
  .qr-strip-text { padding: 16px 20px; justify-content: center; text-align: center; }
  .office-box { padding: 24px 16px; }
  .core-mission-inner { flex-direction: column; text-align: center; }
}
@media (max-width: 600px) {
  .objectives-grid { grid-template-columns: 1fr; }
  .speakers-grid { grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); }
  .gallery-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
  .hero-tagline { font-size: 32px; }
  .sponsor-logo-box { min-width: 120px; flex: 0 1 140px; }
}
</style>

<!-- ── HERO ── -->
<section id="hero">
  <div class="hero-inner">
    <div class="hero-left">
      <img src="assets/hero-image-2.png" alt="BIO-AGRI-NEXT" class="logo-responsive">
      <div class="hero-tagline">Successfully<br>Completed</div>
      <div class="hero-desc">Thank you to all our esteemed delegates, exhibitors, speakers, sponsors, partners, and industry leaders for making this edition a remarkable success. Together, we created meaningful conversations, valuable collaborations, and a stronger vision for the future of sustainable agriculture.</div>
      <div class="hero-teaser">
        <div class="hero-teaser-sub">The journey continues...Get ready for</div>
        <div class="hero-teaser-title">Bio-Agri Next 2027 <span style="font-size:13px;color:#c8e0c8;font-style:normal;font-weight:400;">(Season 3)</span></div>
        <div class="hero-teaser-location">📍 New Delhi</div>
      </div>
    </div>
    <div class="hero-right">
      <img src="assets/hero-image-new.png" alt="BIO-AGRI NEXT 2026 inauguration ceremony">
      <div class="hero-right-overlay"></div>
    </div>
  </div>
</section>

<!-- ── QR STRIP ── -->
<div class="qr-strip">
  <div class="qr-strip-img">
    <img src="assets/Photos QR.jpeg" alt="Scan for Photos">
  </div>
  <div class="qr-strip-text">
    <div>
      <p>📷 GET YOUR PHOTOS</p>
      <small>SCAN QR &amp; FIND YOUR PHOTOS</small>
    </div>
  </div>
</div>

<!-- ── SUMMARY ── -->
<section id="summary">
  <div class="container">
    <div class="section-title">
      <h2>Summary</h2>
      <div class="gold-line"></div>
    </div>
    <p>The <strong>2nd Edition of BioAgri Next Global Conference &amp; Expo 2026</strong> was successfully organized on <strong>May 14–15, 2026 at Hyatt Regency, Pune</strong>, bringing together policymakers, scientists, industry leaders, agri-input companies, startups, researchers, and global stakeholders from the agricultural biologicals ecosystem. Organized by <strong>Snail Integral Pvt. Ltd.</strong>, powered by <strong>Kan Biosys</strong> and <strong>Novonesis</strong>, and supported by <strong>Zydex Group</strong> and <strong>Epilogic India</strong>, the event was centered around the theme <em>"India as the Global Manufacturing Hub for Agricultural Biologicals."</em></p>
    <p>The conference was inaugurated (online) by <strong>Shri Dattatray Bharne</strong>, Hon'ble Minister of Agriculture, Government of Maharashtra, who emphasized the growing importance of agricultural biologicals in driving sustainable farming, improving soil health, and strengthening India's agricultural economy. The two-day event featured keynote sessions, policy dialogues, CEO &amp; CXO roundtables, technical discussions, networking opportunities, and an extensive expo showcasing innovative biological products, crop nutrition solutions, and sustainable agri-technologies.</p>
    <p>BioAgri Next 2026 witnessed strong participation from national and international organizations and served as a powerful platform for collaboration, knowledge exchange, innovation, and strategic partnerships.</p>
    <section id="gallery">
      <div class="container">
        <div class="gallery-grid">
          <div class="gallery-item"><img src="assets/gallery/2.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
          <div class="gallery-item"><img src="assets/gallery/3.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
          <div class="gallery-item"><img src="assets/gallery/4.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
          <div class="gallery-item"><img src="assets/gallery/5.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
          <div class="gallery-item"><img src="assets/gallery/6.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
          <div class="gallery-item"><img src="assets/gallery/7.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
          <div class="gallery-item"><img src="assets/gallery/8.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
          <div class="gallery-item"><img src="assets/gallery/9.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
          <div class="gallery-item"><img src="assets/gallery/10.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
          <div class="gallery-item"><img src="assets/gallery/11.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
          <div class="gallery-item"><img src="assets/gallery/12.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
          <div class="gallery-item"><img src="assets/gallery/13.jpg" alt="" onerror="this.parentElement.innerHTML='<div class=gallery-placeholder>Gallery Image</div>'"></div>
        </div>
      </div>
    </section>
  </div>
</section>

<!-- ── SPEAKERS ── -->
<section id="speakers">
  <div class="container">
    <div class="section-title">
      <h2>Our Respected Speakers</h2>
      <div class="gold-line"></div>
    </div>
    <div class="speakers-grid">
      <?php
        $speakers = [
          ["name"=>"Shri Dattatray Bharne Ji","title"=>"Hon'ble Minister of Agriculture","org"=>"Govt. of Maharashtra","img"=>"assets/speakers/1.jpg"],
          ["name"=>"Mr. Sunil Borkar","title"=>"Senior Official","org"=>"Maharashtra Agriculture Dept.","img"=>"assets/speakers/2.jpg"],
          ["name"=>"Mr. Sarjiwan Manhas","title"=>"Chief Sustainability Officer & Head GreenAg","org"=>"Crystal Crop Protection","img"=>"assets/speakers/3.jpg"],
          ["name"=>"Ms. Sandeepa Kanitkar","title"=>"CMD","org"=>"Kan Biosys","img"=>"assets/speakers/4.jpg"],
          ["name"=>"Dr. MS Rao","title"=>"Former Principal Scientist","org"=>"ICAR – IIHR","img"=>"assets/speakers/5.jpg"],
          ["name"=>"Mr. Shanmugam Sambanthan","title"=>"Head - Agriculture, MEIA","org"=>"Novonesis","img"=>"assets/speakers/6.jpg"],
          ["name"=>"Mr. Manoj Varshney","title"=>"MD & CEO","org"=>"IFFCO-MC Crop Science Pvt. Ltd.","img"=>"assets/speakers/7.jpg"],
          ["name"=>"Mr. Debabrata Sarkar","title"=>"CMD, MicroAlgue Solutions & President–APAC (Alga Energy)","org"=>"","img"=>"assets/speakers/8.jpg"],
          ["name"=>"Mr. Manoj Lingeri","title"=>"Head of Regulatory Science","org"=>"Bayer CropScience Limited","img"=>"assets/speakers/9.jpg"],
          ["name"=>"Dr. A John Peter","title"=>"CMD","org"=>"Varsha Bioscience & Technology","img"=>"assets/speakers/10.jpg"],
          ["name"=>"Mr. Joy Tilaak Deb","title"=>"President - India Business","org"=>"Anu Products Ltd.","img"=>"assets/speakers/11.jpg"],
          ["name"=>"Dr. Shailendra Singh","title"=>"COO - Agri business","org"=>"Zydex Group","img"=>"assets/speakers/12.jpg"],
          ["name"=>"Dr. Mukesh Patel","title"=>"Co-Founder & MD","org"=>"Agriland Biotech Limited","img"=>"assets/speakers/13.jpg"],
          ["name"=>"Dr. KRK Reddy","title"=>"MD","org"=>"Sri BioAesthetics Pvt. Ltd.","img"=>"assets/speakers/14.jpg"],
          ["name"=>"Ms. Kalyani Narayanan","title"=>"VP - IB & Strategy","org"=>"T.Stanes and Company Ltd.","img"=>"assets/speakers/15.jpg"],
          ["name"=>"Dr. Abhijit A. Pujari","title"=>"Director SWAFE Bioworks & Director, EpiLogic India","org"=>"","img"=>"assets/speakers/16.jpg"],
          ["name"=>"Dr. Sanjay Nagi","title"=>"Founder & Managing Director","org"=>"MIC","img"=>"assets/speakers/17.jpg"],
          ["name"=>"Dr. Rajeev Dwiwedi","title"=>"Business Manager - South Asia","org"=>"Novonesis","img"=>"assets/speakers/18.jpg"],
          ["name"=>"Mr. Yogesh Mohite","title"=>"Portfolio Lead - Fungicides & Biologicals ASIA","org"=>"Bayer CropScience","img"=>"assets/speakers/19.jpg"],
          ["name"=>"Dr. Renuka Diwan","title"=>"CEO","org"=>"Bioprime","img"=>"assets/speakers/20.jpg"],
          ["name"=>"Mr. Raj Kumar Agarwal","title"=>"Founder & Managing Partner","org"=>"RAY One Agri Consulting LLP","img"=>"assets/speakers/21.jpg"],
          ["name"=>"Dr. Athreya Devanur","title"=>"Executive Director","org"=>"Agrilife (India) Private Limited","img"=>"assets/speakers/22.jpg"],
          ["name"=>"Mr. Maheswaran Ramathas","title"=>"VP - Product Development","org"=>"Reliance Industries Limited","img"=>"assets/speakers/23.jpg"],
          ["name"=>"Mr. Satish Tiwari","title"=>"VP - Sales & Marketing","org"=>"Heranba Industries Ltd.","img"=>"assets/speakers/24.jpg"],
          ["name"=>"Mr. Sanjay Srivastava","title"=>"Business Head - Fertilizer","org"=>"Hindalco Industries","img"=>"assets/speakers/25.jpg"],
          ["name"=>"Mr. Sushil Kumar Bahuguna","title"=>"Commercial leader - IMEA","org"=>"Momentive","img"=>"assets/speakers/26.jpg"],
          ["name"=>"Mr. Kanwal Bhat","title"=>"Country Manager","org"=>"Groundwork Bioag, Israel","img"=>"assets/speakers/27.jpg"],
          ["name"=>"Dr. Jitendra Singh","title"=>"Vice President","org"=>"AquAgri Processing Pvt. Ltd.","img"=>"assets/speakers/28.jpg"],
          ["name"=>"Mr. Jigar Mistry","title"=>"Director","org"=>"Agrilogy Bioscience Pvt Ltd.","img"=>"assets/speakers/29.jpg"],
          ["name"=>"Dr. Shankar Gangadharan","title"=>"Senior Director","org"=>"Miyabi Agroscience","img"=>"assets/speakers/30.jpg"],
          ["name"=>"Mr. Mohanish Dusariya","title"=>"Business Head - Fertilizer","org"=>"Scimplify","img"=>"assets/speakers/31.jpg"],
          ["name"=>"Mr. Nimish Gangrade","title"=>"Director","org"=>"Global Agriculture | Krishak Jagat","img"=>"assets/speakers/32.jpg"],
          ["name"=>"Dr. C. K. Timbadia","title"=>"Vice Chancellor","org"=>"Gujarat Natural Farming Science Univ.","img"=>"assets/speakers/33.jpg"],
          ["name"=>"Dr. Sawan Kumar","title"=>"Deputy Director Quality Assurance","org"=>"Sea6 Energy Pvt. Ltd.","img"=>"assets/speakers/34.jpg"],
          ["name"=>"Mr. Kiran Antre","title"=>"Founder & Director","org"=>"Dhruv Agritechnologies Pvt. Ltd.","img"=>"assets/speakers/35.jpg"],
          ["name"=>"Mr. Prashant Dharpure","title"=>"Managing Director","org"=>"Bandhan Agritech Pvt. Ltd.","img"=>"assets/speakers/36.jpg"],
          ["name"=>"Dr. Prafull Gadge","title"=>"CEO & Principal Scientist","org"=>"Biome Technologies Pvt. Ltd.","img"=>"assets/speakers/37.jpg"],
          ["name"=>"Dr. Naresh Shejwal","title"=>"Chief Sustainable Officer","org"=>"Biome Technologies Pvt. Ltd.","img"=>"assets/speakers/38.jpg"],
          ["name"=>"Dr. Vasudeo Zambare","title"=>"Chief Innovation Officer","org"=>"Sonkul Agro Industries Pvt. Ltd.","img"=>"assets/speakers/39.jpg"],
          ["name"=>"Mr. Gijs Manneveld","title"=>"Managing Director","org"=>"EpiLogic GmbH, Germany","img"=>"assets/speakers/40.jpg"],
          ["name"=>"Mr. Reza Jivani","title"=>"Managing Director","org"=>"Vikas Crop Care","img"=>"assets/speakers/41.jpg"],
          ["name"=>"Mr. Arpit Jain","title"=>"Director","org"=>"Fenton Chemicals","img"=>"assets/speakers/42.jpg"],
          ["name"=>"Dr. Asaithambi Manickam","title"=>"Founder & CEO","org"=>"Miyabi Agroscience","img"=>"assets/speakers/43.jpg"],
          ["name"=>"Dr. Saurabh Tripathi","title"=>"General Manager R&D","org"=>"Crystal Crop Protection","img"=>"assets/speakers/44.jpg"],
          ["name"=>"Mr. Pravin Shinde","title"=>"Director and CEO","org"=>"Sar Agro Industries Pvt. Ltd.","img"=>"assets/speakers/45.jpg"],
          ["name"=>"Mr. Manoj AM","title"=>"Head – Regulatory Affairs & BD","org"=>"T-Stanes and Company Ltd.","img"=>"assets/speakers/46.jpg"],
          ["name"=>"Mr. Om Laxman Dole","title"=>"Executive Director","org"=>"Godavari Biofertilizer Industries","img"=>"assets/speakers/47.jpg"],
          ["name"=>"Ms. Shivali Sugand","title"=>"Founder","org"=>"GreenGrahi Solutions Pvt. Ltd.","img"=>"assets/speakers/48.jpg"],
          ["name"=>"Ms. Monika Siri Pasumarthi","title"=>"Management Trainee","org"=>"Bandhan Agritech Pvt. Ltd.","img"=>"assets/speakers/49.jpg"],
          ["name"=>"Mr. Dnyaneshwar Shirsat","title"=>"Manager Export and Import","org"=>"Anand Agro Care, Nashik","img"=>"assets/speakers/50.jpg"],
          ["name"=>"Ms. Arti Khare","title"=>"Director & Co-Founder","org"=>"Snail Integral Pvt. Ltd.","img"=>"assets/speakers/51.jpg"],
          ["name"=>"Mr. Amit BK Khare","title"=>"Founder & Managing Partner","org"=>"Snail Integral Pvt. Ltd.","img"=>"assets/speakers/52.jpg"],
        ];
        foreach ($speakers as $v):
      ?>
      <div class="speaker-card">
        <img src="<?= $v['img']; ?>" alt="" onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2282%22 height=%2294%22><rect width=%2282%22 height=%2294%22 fill=%22%23e5e7eb%22/></svg>'">
        <h4><?= $v['name']; ?></h4>
        <p><?= $v['title']; ?><br><?= $v['org']; ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── SPONSORS ── -->
<!-- ── SPONSORS ── -->
<section id="sponsors">
  <div class="container">
    <div class="section-title">
      <h2 class="mb-3">Thank You – Sponsors, Partners &amp; Exhibitors</h2>
      <div class="gold-line"></div>
      <h3 style="margin-top:1rem;font-size:1rem;text-transform:none;letter-spacing:0;color:#374151;font-weight:500;">Thank You for Being Part of Bio-Agri Next 2026 and making it a Grand Success</h3>
    </div>

    <!-- Powered By -->
    <div class="sponsor-tier">
      <h3>Powered By</h3>
      <div class="sponsor-logos">
        <div class="sponsor-logo-box tall"><a href="https://www.kanbiosys.com/" target="_blank"><img src="assets/partners-logo/Powered by.png" alt="Kan Biosys"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.novonesis.com/" target="_blank"><img src="assets/partners-logo/Novonesis.png" alt="Novonesis"></a></div>
      </div>
    </div>

    <!-- Supported By -->
    <div class="sponsor-tier">
      <h3>Supported By</h3>
      <div class="sponsor-logos">
        <div class="sponsor-logo-box tall"><a href="https://zydexgroup.com/" target="_blank"><img src="assets/partners-logo/Supported by - 1.png" alt="Zydex"></a></div>
        <div class="sponsor-logo-box tall"><a href="https://www.epilogic.in/" target="_blank"><img src="assets/partners-logo/Supported by - 2.png" alt="EpiLogic"></a></div>
      </div>
    </div>

    <!-- Gold + Lanyard + Memento -->
    <div class="sponsor-tier sponsor-tier--flex">
      <div class="sponsor-subtier sponsor-subtier--wide">
        <h3>Gold Sponsors</h3>
        <div class="sponsor-logos">
          <div class="sponsor-logo-box tall"><a href="https://www.iffco.in/en/corporate" target="_blank"><img src="assets/partners-logo/IFFCO.png" alt="IFFCO"></a></div>
          <div class="sponsor-logo-box tall"><a href="https://sml-ltd.com/sml-home/" target="_blank"><img src="assets/partners-logo/SML-Logo.png" alt="SML"></a></div>
        </div>
      </div>
      <div class="sponsor-subtier">
        <h3>Lanyard Sponsor</h3>
        <div class="sponsor-logos">
          <div class="sponsor-logo-box tall"><a href="https://fentonchemical.com/" target="_blank"><img src="assets/partners-logo/Fenton.png" alt="Fenton"></a></div>
        </div>
      </div>
      <div class="sponsor-subtier">
        <h3>Memento Sponsor</h3>
        <div class="sponsor-logos">
          <div class="sponsor-logo-box tall"><a href="https://saragros.com/" target="_blank"><img src="assets/partners-logo/Sar Agro.png" alt="Sar Agro"></a></div>
        </div>
      </div>
    </div>

    <!-- Kit + Tea/Coffee -->
    <div class="sponsor-tier sponsor-tier--flex">
      <div class="sponsor-subtier">
        <h3>Kit Sponsor</h3>
        <div class="sponsor-logos">
          <div class="sponsor-logo-box tall"><a href="https://www.scimplify.com/" target="_blank"><img src="assets/partners-logo/Scimplify logo.png" alt="Scimplify"></a></div>
        </div>
      </div>
      <div class="sponsor-subtier sponsor-subtier--wide">
        <h3>Tea/Coffee Sponsor</h3>
        <div class="sponsor-logos">
          <div class="sponsor-logo-box tall"><a href="https://bandhanagri.com/" target="_blank"><img src="sponsor/bandhan.png" alt="Bandhan Agri"></a></div>
          <div class="sponsor-logo-box tall"><a href="https://cropcarefed.in/" target="_blank"><img src="sponsor/ccfi.png" alt="CCFI"></a></div>
        </div>
      </div>
    </div>

    <!-- Agenda + Badge -->
    <div class="sponsor-tier sponsor-tier--flex">
      <div class="sponsor-subtier">
        <h3>Agenda Sponsor</h3>
        <div class="sponsor-logos">
          <div class="sponsor-logo-box tall"><a href="https://www.adityabirla.com/" target="_blank"><img src="sponsor/adityabirla.png" alt="Hindalco"></a></div>
        </div>
      </div>
      <div class="sponsor-subtier">
        <h3>Badge Sponsor</h3>
        <div class="sponsor-logos">
          <div class="sponsor-logo-box tall"><a href="https://www.greengrahi.com/" target="_blank"><img src="sponsor/green.png" alt="Green Grahi"></a></div>
        </div>
      </div>
    </div>

    <!-- Associate Sponsors -->
    <div class="sponsor-tier">
      <h3>Associate Sponsors</h3>
      <div class="sponsor-logos">
        <div class="sponsor-logo-box"><a href="https://thakarchemicals.com/" target="_blank"><img src="assets/Thakar.png" alt="Thakar"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.crystalcropprotection.com/" target="_blank"><img src="assets/partners-logo/cry.jpeg" alt="Crystal Crop"></a></div>
        <div class="sponsor-logo-box"><a href="https://groundworkbioag.com/" target="_blank"><img src="sponsor/round.png" alt="Ground Work"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.aquagri.in/" target="_blank"><img src="assets/partners-logo/Aqua.png" alt="AquAgri"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.dhanuka.com/" target="_blank"><img src="sponsor/dhanuka.png" alt="Dhanuka"></a></div>
      </div>
      <div class="sponsor-logos mt-3">
        <div class="sponsor-logo-box"><a href="https://www.dhruvagri.com/" target="_blank"><img src="sponsor/dhruv.png" alt="Dhruv"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.tstanes.com/" target="_blank"><img src="assets/partners-logo/Tstanes.png" alt="T.Stanes"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.momentive.com/en-us" target="_blank"><img src="assets/partners-logo/Momentive-logo.png" alt="Momentive"></a></div>
        <div class="sponsor-logo-box"><a href="https://na.algaenergy.com/" target="_blank"><img src="sponsor/agma.png" alt="AGMA"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.heranba.co.in/" target="_blank"><img src="assets/partners-logo/Heranba.png" alt="Heranba"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.bayer.com/en/" target="_blank"><img src="assets/partners-logo/Bayer.png" alt="Bayer"></a></div>
      </div>
    </div>

    <!-- Institutional Partner -->
    <div class="sponsor-tier">
      <h3>Institutional Partner</h3>
      <div class="sponsor-logos">
        <div class="sponsor-logo-box tall"><a href="https://goau.gujarat.gov.in/" target="_blank"><img src="sponsor/gnfsu.png" alt="GNFSU"></a></div>
      </div>
    </div>

    <!-- Industry Association Partners -->
    <div class="sponsor-tier">
      <h3>Industry Association Partners</h3>
      <div class="sponsor-logos">
        <div class="sponsor-logo-box tall"><a href="https://bipaindia.org/" target="_blank"><img src="assets/partners-logo/Industry Association Partner - 5.png" alt="BIPA"></a></div>
        <div class="sponsor-logo-box tall"><a href="https://basai.org/" target="_blank"><img src="assets/partners-logo/Industry Association Partner - 1.png" alt="BASAI"></a></div>
        <div class="sponsor-logo-box tall"><a href="https://aimassociationindia.com/" target="_blank"><img src="assets/partners-logo/Aim.png" alt="AIM"></a></div>
        <div class="sponsor-logo-box tall"><img src="assets/partners-logo/Industry Association Partner - 3.png" alt="Partner 3"></div>
      </div>
      <div class="sponsor-logos mt-3">
        <div class="sponsor-logo-box tall"><img src="sponsor/indian.png" alt="ACFI"></div>
        <div class="sponsor-logo-box tall"><a href="http://www.asianpgpr.com" target="_blank"><img src="assets/partners-logo/PGPR.png" alt="PGPR"></a></div>
        <div class="sponsor-logo-box tall"><a href="https://imma.co.in/" target="_blank"><img src="assets/partners-logo/Industry Association Partner - 4.png" alt="IMMA"></a></div>
        <div class="sponsor-logo-box tall"><a href="https://www.acfiindia.com/" target="_blank"><img src="assets/partners-logo/Industry Association Partner - 2.png" alt="ACFI"></a></div>
      </div>
    </div>

    <!-- Knowledge + Strategic Partners -->
    <div class="sponsor-tier sponsor-tier--flex">
      <div class="sponsor-subtier">
        <h3>Knowledge Partners</h3>
        <div class="sponsor-logos">
          <div class="sponsor-logo-box tall"><a href="https://marketinsightconsultants.com/" target="_blank"><img src="assets/partners-logo/MIC-Logo.png" alt="MIC"></a></div>
          <div class="sponsor-logo-box tall"><a href="https://sml-ltd.com/sml-home/" target="_blank"><img src="assets/KAKV Logo.png" alt="SML"></a></div>
        </div>
      </div>
      <div class="sponsor-subtier">
        <h3>Strategic Partners</h3>
        <div class="sponsor-logos">
          <div class="sponsor-logo-box tall"><img src="assets/partners-logo/Strategic Partner - 1.png" alt="Strategic 1"></div>
          <div class="sponsor-logo-box tall"><a href="https://www.rayconsulting.in/" target="_blank"><img src="assets/partners-logo/Strategic Partner - 2.png" alt="Strategic 2"></a></div>
        </div>
      </div>
    </div>

    <!-- Media Partners -->
    <div class="sponsor-tier">
      <h3>Media Partners</h3>
      <div class="sponsor-logos">
        <div class="sponsor-logo-box tall"><a href="https://fasalkranti.in/" target="_blank"><img src="assets/Fasal Kranti.png" alt="Fasal Kranti"></a></div>
        <div class="sponsor-logo-box tall"><a href="https://www.pestology.in/" target="_blank"><img src="assets/Pestology.jpeg" alt="Pestology"></a></div>
        <div class="sponsor-logo-box tall"><a href="https://www.global-agriculture.com/" target="_blank"><img src="assets/partners-logo/global.png" alt="Global"></a></div>
        <div class="sponsor-logo-box tall"><a href="https://krishijagran.com/" target="_blank"><img src="assets/media/logo/kj logo dark.png" alt="Krishak Jagat"></a></div>
      </div>
    </div>

    <!-- Global + Podcast Partners -->
    <div class="sponsor-tier sponsor-tier--flex">
      <div class="sponsor-subtier">
        <h3>Global Partner</h3>
        <div class="sponsor-logos">
          <div class="sponsor-logo-box tall"><a href="https://www.bioagworld.com/" target="_blank"><img src="assets/partners-logo/Global Partner.png" alt="Global Partner"></a></div>
        </div>
      </div>
      <div class="sponsor-subtier">
        <h3>Podcast Partner</h3>
        <div class="sponsor-logos">
          <div class="sponsor-logo-box tall"><img src="assets/partners-logo/Podcast Partner.png" alt="Podcast Partner"></div>
        </div>
      </div>
    </div>

    <div class="gold-line" style="margin-top:24px;"></div>

    <!-- Our Exhibitors -->
    <div class="sponsor-tier" style="margin-top:24px;">
      <h3>Our Exhibitors</h3>
      <div class="sponsor-logos">
        <div class="sponsor-logo-box"><a href="https://www.growindigo.co.in/" target="_blank"><img src="assets/exhibitors/growindigo.png" alt="Growindigo"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.heranba.co.in/" target="_blank"><img src="assets/exhibitors/heranba.png" alt="Heranba"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.devamrutagrotech.com/" target="_blank"><img src="assets/exhibitors/devamrut.png" alt="Devamrut"></a></div>
        <div class="sponsor-logo-box"><a href="https://sribioaesthetics.com/" target="_blank"><img src="assets/exhibitors/sribio.png" alt="SriBio"></a></div>
        <div class="sponsor-logo-box"><a href="https://saragros.com/" target="_blank"><img src="assets/exhibitors/sar.png" alt="SAR"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.momentive.com/en-us" target="_blank"><img src="assets/exhibitors/momentive.png" alt="Momentive"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.tstanes.com/" target="_blank"><img src="assets/exhibitors/stanes.png" alt="Stanes"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.scimplify.com/" target="_blank"><img src="assets/exhibitors/scimplify.png" alt="Scimplify"></a></div>
      </div>
      <div class="sponsor-logos mt-3">
        <div class="sponsor-logo-box"><a href="https://vikascropcare.com/" target="_blank"><img src="assets/exhibitors/vikas-crop-care.png" alt="Vikas Crop Care"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.cefonemicrobial.com/" target="_blank"><img src="assets/exhibitors/cefone.png" alt="Cefone"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.bhoovedyam.in/" target="_blank"><img src="assets/exhibitors/reliance-new-energy.png" alt="Reliance New Energy"></a></div>
        <div class="sponsor-logo-box"><a href="https://agrilogy.in/" target="_blank"><img src="assets/exhibitors/agrilogy.png" alt="Agrilogy Bioscience"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.ratnakarindia.in/" target="_blank"><img src="assets/exhibitors/ratnakar.png" alt="Ratnakar India Ltd"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.sea6energy.com/" target="_blank"><img src="assets/exhibitors/sea6-energy.png" alt="Sea6 Energy"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.greif.com/" target="_blank"><img src="assets/exhibitors/greif.png" alt="Greif"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.dhruvagri.com/" target="_blank"><img src="assets/exhibitors/dhruv.png" alt="Dhruv Agritechnologies"></a></div>
      </div>
      <div class="sponsor-logos mt-3">
        <div class="sponsor-logo-box"><a href="https://www.skissancare.com/" target="_blank"><img src="assets/exhibitors/sathyam.png" alt="Sathyam"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.epilogic.in/" target="_blank"><img src="assets/exhibitors/epilogic.png" alt="EpiLogic"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.iffco.in/en/corporate" target="_blank"><img src="assets/exhibitors/iffco-mc.png" alt="IFFCO-MC"></a></div>
        <div class="sponsor-logo-box"><a href="https://zydexgroup.com/" target="_blank"><img src="assets/exhibitors/zydex.png" alt="Zydex"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.aquagri.in/" target="_blank"><img src="assets/exhibitors/aquagri.png" alt="AquAgri"></a></div>
        <div class="sponsor-logo-box"><a href="https://bandhanagri.com/" target="_blank"><img src="assets/exhibitors/bandhan-agro.png" alt="Bandhan Agro"></a></div>
        <div class="sponsor-logo-box"><a href="https://miyabiagro.com/" target="_blank"><img src="assets/exhibitors/miyabi.png" alt="Miyabi Agroscience"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.kalpflexibles.net/" target="_blank"><img src="assets/exhibitors/kalp.png" alt="Kalp Flexible Packaging"></a></div>
      </div>
      <div class="sponsor-logos mt-3">
        <div class="sponsor-logo-box"><a href="https://fentonchemical.com/" target="_blank"><img src="assets/exhibitors/fenton.png" alt="Fenton Chemicals"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.hariorganic.co.in/" target="_blank"><img src="assets/exhibitors/hom.png" alt="HOM"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.varshabioscience.com/" target="_blank"><img src="assets/exhibitors/varsha-bioscience.png" alt="Varsha Bioscience"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.knbiosciences.in/" target="_blank"><img src="assets/exhibitors/av-biosciences.png" alt="AV Biosciences"></a></div>
        <div class="sponsor-logo-box"><a href="https://marisymbio.com/" target="_blank"><img src="assets/exhibitors/marisym-biologicals.png" alt="Marisym Biologicals"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.arkchemicals.in" target="_blank"><img src="assets/exhibitors/ark.png" alt="ARK"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.withoutcylinderpouch.in/" target="_blank"><img src="assets/exhibitors/pouchmate.png" alt="Pouchmate"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.bioorganic.co.in/" target="_blank"><img src="assets/exhibitors/s-logo.png" alt="Sonkul Agro"></a></div>
      </div>
      <div class="sponsor-logos mt-3">
        <div class="sponsor-logo-box"><a href="https://www.agrilife.in/" target="_blank"><img src="assets/exhibitors/agri-life.png" alt="Agri Life"></a></div>
        <div class="sponsor-logo-box"><a href="https://peptechbio.com/" target="_blank"><img src="assets/exhibitors/pbl.png" alt="PBL"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.kanbiosys.com/" target="_blank"><img src="assets/exhibitors/kan-biosys.png" alt="Kan Biosys"></a></div>
        <div class="sponsor-logo-box"><a href="https://sml-ltd.com/sml-home/" target="_blank"><img src="assets/exhibitors/sml.png" alt="SML"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.agroxa.in/" target="_blank"><img src="assets/exhibitors/agroxa.png" alt="Agroxa Bio Innovations"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.biometechnologies.in/" target="_blank"><img src="assets/exhibitors/biome.png" alt="Biome"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.chipku.org/" target="_blank"><img src="assets/exhibitors/turning-point.png" alt="Turning Point Natural Care"></a></div>
        <div class="sponsor-logo-box"><a href="https://godavaribiorefineries.com/" target="_blank"><img src="assets/exhibitors/godavari.png" alt="Godavari"></a></div>
        <div class="sponsor-logo-box"><a href="https://www.sscl.in" target="_blank"><img src="assets/exhibitors/suraj-shree.png" alt="Suraj Shree"></a></div>
      </div>
    </div>
  </div>
</section>

<!-- ── ABOUT ── -->
<section id="about">
  <div class="container">
    <div class="section-title">
      <h2>About BIO-AGRI NEXT 2026</h2>
      <div class="gold-line"></div>
    </div>
    <div class="about-grid">
      <div class="about-text">
        <p>The global agriculture industry is undergoing a fundamental transformation driven by sustainability imperatives, climate change, soil degradation, resistance to conventional chemicals, and increasing consumer demand for safe and residue-free food. Agricultural biologicals — including biopesticides, biofertilizers, biostimulants, microbial solutions, and plant health promoters — are emerging as the fastest-growing segment within agri-inputs.</p>
        <p>Globally, the agricultural biologicals market is estimated to be growing at 12–14% CAGR, significantly outpacing conventional agrochemicals. Regions such as North America, Europe, Latin America, and Asia-Pacific are accelerating adoption due to regulatory pressure, climate resilience needs, and ESG commitments by agribusinesses.</p>
        <p>India, with its vast agro-climatic diversity, strong scientific base, large domestic market, cost-competitive manufacturing ecosystem, and progressive government initiatives, is uniquely positioned to become the global hub for agricultural biologicals — from R&amp;D and manufacturing to validation, scale-up, and exports.</p>
        <p>The 1st Edition of BioAgri Next Global Conference &amp; Expo successfully created a dedicated platform for stakeholders across policy, industry, science, and markets. Building on this momentum, the 2nd Edition (2026) aims to take a decisive global leap — positioning India not just as a large market, but as a global innovation, manufacturing, and knowledge centre for biological agriculture.</p>
      </div>
      <div class="about-imgs">
        <div class="about-img-wrap">
          <img src="assets/about/14.jpg" alt="BioAgri Next 2026" onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22220%22><rect width=%22600%22 height=%22220%22 fill=%22%23d1fae5%22/></svg>'">
        </div>
        <div class="about-img-wrap">
          <img src="assets/about/15.jpg" alt="About BioAgri Next" onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22220%22><rect width=%22600%22 height=%22220%22 fill=%22%23d1fae5%22/></svg>'">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── OBJECTIVES ── -->
<section id="objectives">
  <div class="container">
    <div class="section-title">
      <h2>Our Objectives</h2>
      <div class="gold-line"></div>
    </div>
    <div class="objectives-grid">
      <div class="obj-card">
        <div class="obj-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="#4caf50" stroke-width="2" viewBox="0 0 24 24"><path d="M7 20h10M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/></svg></div>
        <h3>Promote Agricultural Biologicals</h3>
        <p>Accelerate the global adoption of bio-based agricultural inputs including bio-pesticides, bio-fertilizers, bio-stimulants, and allied biological solutions.</p>
      </div>
      <div class="obj-card">
        <div class="obj-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24"><path d="M21.54 15H17a2 2 0 0 0-2 2v4.54"/><path d="M7 3.34V5a3 3 0 0 0 3 3a2 2 0 0 1 2 2c0 1.1.9 2 2 2a2 2 0 0 0 2-2c0-1.1.9-2 2-2h3.17"/><path d="M11 21.95V18a2 2 0 0 0-2-2a2 2 0 0 1-2-2v-1a2 2 0 0 0-2-2H2.05"/><circle cx="12" cy="12" r="10"/></svg></div>
        <h3>Foster Global Collaboration</h3>
        <p>Create a platform for international dialogue, partnerships, and joint ventures between governments, research institutions, and private enterprises.</p>
      </div>
      <div class="obj-card">
        <div class="obj-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="#c8960c" stroke-width="2" viewBox="0 0 24 24"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg></div>
        <h3>Showcase Innovation</h3>
        <p>Highlight breakthrough technologies, products, and practices driving the biological revolution in agriculture.</p>
      </div>
      <div class="obj-card">
        <div class="obj-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="#8B4513" stroke-width="2" viewBox="0 0 24 24"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg></div>
        <h3>Enable Market Access</h3>
        <p>Facilitate B2B matchmaking and trade opportunities for manufacturers, distributors, and end-users across global markets.</p>
      </div>
      <div class="obj-card">
        <div class="obj-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="#6b7280" stroke-width="2" viewBox="0 0 24 24"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10M12 3v18M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/></svg></div>
        <h3>Policy &amp; Regulatory Dialogue</h3>
        <p>Engage policymakers in discussions around regulatory frameworks, subsidies, and support systems for biological agriculture.</p>
      </div>
      <div class="obj-card">
        <div class="obj-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="#1a4d2e" stroke-width="2" viewBox="0 0 24 24"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg></div>
        <h3>Knowledge Exchange</h3>
        <p>Provide a forum for sharing research findings, field trial data, and best practices in biological crop management.</p>
      </div>
      <div class="core-mission">
        <div class="core-mission-inner">
          <div class="core-mission-icon"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#c8960c" stroke-width="2" viewBox="0 0 24 24"><path d="M12 16h.01M16 16h.01"/><path d="M3 19a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.5a.5.5 0 0 0-.769-.422l-4.462 2.844A.5.5 0 0 1 15 10.5v-2a.5.5 0 0 0-.769-.422L9.77 10.922A.5.5 0 0 1 9 10.5V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2z"/><path d="M8 16h.01"/></svg></div>
          <div>
            <h3>Biologicals Made in India – For the World</h3>
            <p>Position India as a global manufacturing and innovation hub for agricultural biologicals.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── CONFERENCE STRUCTURE ── -->
<section id="conference">
  <div class="container">
    <div class="section-title" style="position:relative;z-index:1;">
      <h2>Conference Structure</h2>
      <div class="gold-line"></div>
    </div>
    <div class="conference-grid" style="margin-top:32px;">
      <div class="conf-card">
        <div class="conf-icon forest"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24"><path d="m11 7.601-5.994 8.19a1 1 0 0 0 .1 1.298l.817.818a1 1 0 0 0 1.314.087L15.09 12"/><path d="M16.5 21.174C15.5 20.5 14.372 20 13 20c-2.058 0-3.928 2.356-6 2-2.072-.356-2.775-3.369-1.5-4.5"/><circle cx="16" cy="7" r="5"/></svg></div>
        <h3>Global Conference</h3>
        <ul class="conf-list">
          <li>Keynotes, Ministerial and policy dialogues</li>
          <li>Global CEO &amp; CXO roundtables</li>
          <li>Scientific and regulatory deep-dives</li>
        </ul>
      </div>
      <div class="conf-card">
        <div class="conf-icon leaf"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/></svg></div>
        <h3>Exhibition &amp; Innovation</h3>
        <ul class="conf-list">
          <li>Indian and global biological product manufacturers</li>
          <li>R&amp;D institutions and startups</li>
          <li>Contract manufacturing &amp; formulation partners</li>
          <li>Testing, validation, and certification agencies</li>
        </ul>
      </div>
      <div class="conf-card">
        <div class="conf-icon earth"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/></svg></div>
        <h3>Networking &amp; Matchmaking</h3>
        <ul class="conf-list">
          <li>Curated B2B &amp; B2C sessions</li>
          <li>Investor Meetings — Startup Interactions</li>
          <li>Global buyer — Indian supplier connects</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ── ORGANIZER ── -->
<section id="organizer">
  <div class="container">
    <div class="section-title">
      <h2>About the Organizer</h2>
      <div class="gold-line"></div>
    </div>
    <h3 style="text-align:center;font-size:1.3rem;font-weight:700;color:#1a1a1a;margin-bottom:20px;">Snail Integral</h3>
    <p class="organizer-intro"><span class="brand">Snail Integral Pvt. Ltd.</span> is a leading agricultural communication and marketing solutions provider, dedicated to enhancing the visibility and impact of businesses in the agriculture and rural sectors. Guided by our tagline, <em>"Visibility Matters,"</em> we offer a comprehensive range of services, including Brand Building, Strategic Marketing, Celebrity Management &amp; TVC Film Production, Corporate Communication, Public Relation, Event Management, Content Creation, and Digital Outreach. Our expertise lies in bridging the gap between innovation and stakeholders, empowering clients to achieve sustainable growth while fostering collaboration among industry leaders, policymakers, and farmers. At Snail Integral, we believe in driving transformation through creative solutions and impactful storytelling, ensuring our partners stand out in an evolving agricultural landscape.</p>
    <div class="services-grid">
      <div class="service-box"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#ef4444" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg><h4>Strategy &amp; Consulting</h4><p>Market research, brand positioning, go-to-market strategy, and business development consulting for agriculture and allied sectors.</p></div>
      <div class="service-box"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg><h4>Digital &amp; Technology</h4><p>Website development, digital marketing, social media management, SEO/SEM, and technology solutions for events and brands.</p></div>
      <div class="service-box"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#a855f7" stroke-width="2" viewBox="0 0 24 24"><path d="M15.707 21.293a1 1 0 0 1-1.414 0l-1.586-1.586a1 1 0 0 1 0-1.414l5.586-5.586a1 1 0 0 1 1.414 0l1.586 1.586a1 1 0 0 1 0 1.414z"/><path d="m18 13-1.375-6.874a1 1 0 0 0-.746-.776L3.235 2.028a1 1 0 0 0-1.207 1.207L5.35 15.879a1 1 0 0 0 .776.746L13 18"/><circle cx="11" cy="11" r="2"/></svg><h4>Content &amp; Creative</h4><p>Content creation, graphic design, video production, branding, and creative communication for B2B and B2C audiences.</p></div>
      <div class="service-box"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#f97316" stroke-width="2" viewBox="0 0 24 24"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg><h4>Communication &amp; Activations</h4><p>PR, media relations, influencer engagement, on-ground activations, and experiential marketing.</p></div>
    </div>
    <div class="initiatives-box">
      <h4>Other Initiatives</h4>
      <div class="initiatives-pills">
        <span class="pill">Brand R.Comm</span>
        <span class="pill">Coffee Table Book</span>
        <span class="pill">Newsletter</span>
        <span class="pill">Podcast</span>
      </div>
    </div>
  </div>
</section>

<!-- ── CONTACT ── -->
<section id="contact">
  <div class="container">
    <div class="section-title">
      <h2>Contact Us</h2>
      <div class="gold-line"></div>
    </div>
    <div class="contact-grid">
      <div class="contact-card">
        <div class="contact-avatar"><img src="assets/team-photo/Amit Khare.png" alt="Amit BK Khare" onerror="this.parentElement.style.background='#e5e7eb'"></div>
        <h3>Amit BK Khare</h3>
        <p class="contact-role">Founder &amp; Managing Partner</p>
        <div class="contact-detail"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/></svg><span>+91-8750807676<br>+91-9354342588</span></div>
        <div class="contact-detail"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg><span><a href="mailto:amit.khare@snailintegral.com">amit.khare@snailintegral.com</a><br><a href="mailto:bioagri.next@snailintegral.com">bioagri.next@snailintegral.com</a></span></div>
        <div class="contact-qr"><img src="assets/team-photo/Amit Khare QR Code.png" alt="QR" onerror="this.style.display='none'"></div>
      </div>
      <div class="contact-card">
        <div class="contact-avatar"><img src="assets/team-photo/Arpita-New (1).png" alt="Arpita Kaur Matharu" onerror="this.parentElement.style.background='#e5e7eb'"></div>
        <h3>Arpita Kaur Matharu</h3>
        <p class="contact-role">Lead – Digital Marketing</p>
        <div class="contact-detail"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/></svg><span>+91-8700178106<br>+91-8750807676</span></div>
        <div class="contact-detail"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg><span><a href="mailto:info@snailintegral.com">info@snailintegral.com</a><br><a href="mailto:snailintegral@gmail.com">snailintegral@gmail.com</a></span></div>
        <div class="contact-qr"><img src="assets/team-photo/Arpita QR Code.png" alt="QR" onerror="this.style.display='none'"></div>
      </div>
      <div class="contact-card">
        <div class="contact-avatar"><img src="assets/team-photo/Yashi.png" alt="Yashasvi Sharma" onerror="this.parentElement.style.background='#e5e7eb'"></div>
        <h3>Yashasvi Sharma</h3>
        <p class="contact-role">Lead – Business Support</p>
        <div class="contact-detail"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/></svg><span>+91-8527552425<br>+91-8750807676</span></div>
        <div class="contact-detail"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg><span><a href="mailto:marketing@snailintegral.com">marketing@snailintegral.com</a><br><a href="mailto:snailintegral2@gmail.com">snailintegral2@gmail.com</a></span></div>
        <div class="contact-qr"><img src="assets/new-qr.png" alt="QR" onerror="this.style.display='none'"></div>
      </div>
    </div>
    <div class="office-box">
      <div>
        <h3>Office Address</h3>
        <div class="office-item"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg><span>Q-170141, 14th Avenue, Gaur City - 2,<br>Noida Extension, Greater Noida,<br>Uttar Pradesh, India</span></div>
        <div class="office-item"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg><a href="mailto:support@bioagrinext.com">support@bioagrinext.com</a></div>
      </div>
      <div class="visit-divider">
        <h3>Visit Online</h3>
        <a href="https://snailintegral.com/" target="_blank" class="office-link"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>www.snailintegral.com</a>
        <a href="https://bioagrinext.com/" target="_blank" class="office-link"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>www.bioagrinext.com</a>
      </div>
    </div>
  </div>
</section>

<script>
  // Countdown (kept in case needed by layout)
  function updateCountdown() {
    const els = ['days','hours','minutes','seconds'];
    const target = new Date('2026-05-10T23:59:59');
    const diff = target - new Date();
    if (diff <= 0) { els.forEach(id => { const e = document.getElementById(id); if(e) e.textContent='00'; }); return; }
    const vals = [Math.floor(diff/86400000), Math.floor((diff%86400000)/3600000), Math.floor((diff%3600000)/60000), Math.floor((diff%60000)/1000)];
    els.forEach((id,i) => { const e = document.getElementById(id); if(e) e.textContent = String(vals[i]).padStart(2,'0'); });
  }
  updateCountdown();
  setInterval(updateCountdown, 1000);
</script>
@endsection