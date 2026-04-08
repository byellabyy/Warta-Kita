<?php
include 'config/koneksi.php';
include 'header.php';
?>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Source+Sans+3:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* ═══════════════════════════════════════
   WARTAKITA — TENTANG KAMI (REDESIGN v2)
   Softer, more organic editorial style
═══════════════════════════════════════ */

* { box-sizing: border-box; }

:root {
  --red:    #c0392b;
  --red2:   #922b21;
  --red-soft: rgba(192, 57, 43, 0.08);
  --dark:   #111111;
  --mid:    #444444;
  --muted:  #888888;
  --light:  #f7f5f2;
  --white:  #ffffff;
  --border: #e8e3dc;
  --shadow: 0 4px 24px rgba(0,0,0,0.07);
  --shadow-hover: 0 12px 40px rgba(0,0,0,0.13);
  --serif:  'Playfair Display', Georgia, serif;
  --sans:   'Source Sans 3', sans-serif;
  --radius: 16px;
  --radius-sm: 10px;
}

/* ─── DARK MODE ─── */
body.dark {
  --dark:   #f0ece6;
  --mid:    #b8b0a8;
  --muted:  #706860;
  --light:  #1a1714;
  --white:  #231f1c;
  --border: #3a3330;
  --shadow: 0 4px 24px rgba(0,0,0,0.35);
  --shadow-hover: 0 12px 40px rgba(0,0,0,0.5);
  --red-soft: rgba(192, 57, 43, 0.15);
}

/* ─── BASE ─── */
.wk-about {
  font-family: var(--sans);
  max-width: 1060px;
  margin: 0 auto;
  padding: 0 28px 100px;
  color: var(--dark);
}

/* ── Breadcrumb ── */
.wk-crumb {
  display: flex; align-items: center; gap: 7px;
  font-size: 12.5px; font-weight: 500; letter-spacing: .3px;
  color: var(--muted);
  padding: 22px 0 28px;
  border-bottom: 1px solid var(--border);
}
.wk-crumb a { color: var(--red); text-decoration: none; }
.wk-crumb a:hover { text-decoration: underline; }

/* ═══════════════════════════════════════
   HERO — SOFT EDITORIAL
═══════════════════════════════════════ */
.wk-hero {
  position: relative;
  padding: 70px 0 60px;
  display: grid;
  grid-template-columns: 1fr 280px;
  gap: 60px;
  align-items: center;
  margin-bottom: 16px;
}

.wk-hero::after {
  content: '';
  position: absolute;
  bottom: 0; left: 0; right: 0;
  height: 1px;
  background: linear-gradient(90deg, var(--red) 0%, var(--border) 60%, transparent 100%);
}

.wk-hero-kicker {
  display: inline-flex; align-items: center; gap: 10px;
  font-size: 11px; font-weight: 600;
  letter-spacing: 2.5px; text-transform: uppercase;
  color: var(--red);
  margin-bottom: 20px;
  background: var(--red-soft);
  padding: 6px 14px 6px 10px;
  border-radius: 100px;
}
.wk-hero-kicker::before {
  content: '';
  display: block; width: 20px; height: 2px;
  background: var(--red);
  border-radius: 2px;
}

.wk-hero h1 {
  font-family: var(--serif);
  font-size: clamp(38px, 5.5vw, 66px);
  font-weight: 700;
  line-height: 1.05;
  color: var(--dark);
  margin: 0 0 22px;
  letter-spacing: -.5px;
}

.wk-hero h1 em {
  font-style: italic;
  font-weight: 400;
  color: var(--red);
}

.wk-hero-lead {
  font-size: 17px;
  line-height: 1.75;
  color: var(--mid);
  font-weight: 300;
  margin: 0;
  max-width: 500px;
}

.wk-hero-aside {
  position: relative;
  padding: 32px 28px;
  background: linear-gradient(135deg, var(--white) 60%, var(--red-soft));
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
}

.wk-hero-aside::before {
  content: '';
  position: absolute;
  top: 0; left: 24px;
  width: 40px; height: 3px;
  background: var(--red);
  border-radius: 0 0 4px 4px;
}

.wk-hero-aside blockquote {
  font-family: var(--serif);
  font-size: 19px;
  font-style: italic;
  font-weight: 400;
  color: var(--dark);
  line-height: 1.55;
  margin: 0 0 16px;
}
.wk-hero-aside blockquote::before {
  content: '\201C';
  font-size: 48px;
  color: var(--red);
  line-height: 0;
  vertical-align: -18px;
  margin-right: 4px;
  font-style: normal;
  opacity: 0.6;
}

.wk-hero-aside cite {
  display: block;
  font-size: 11.5px; font-weight: 600;
  letter-spacing: 1.5px; text-transform: uppercase;
  color: var(--muted); font-style: normal;
}

/* Date / Meta Bar */
.wk-meta-bar {
  display: flex; align-items: center;
  justify-content: space-between;
  padding: 12px 0;
  margin-bottom: 64px;
  font-size: 11.5px; font-weight: 500;
  letter-spacing: .8px; text-transform: uppercase;
  color: var(--muted);
}
.wk-meta-bar span { color: var(--red); font-weight: 700; }

/* ═══════════════════════════════════════
   SECTION LABEL — SOFTER
═══════════════════════════════════════ */
.wk-section-label {
  display: flex; align-items: center; gap: 16px;
  margin-bottom: 28px;
}
.wk-section-label h2 {
  font-family: var(--serif);
  font-size: 12px; font-weight: 700;
  letter-spacing: 2.5px; text-transform: uppercase;
  color: var(--muted); margin: 0;
  white-space: nowrap;
}
.wk-section-label::before,
.wk-section-label::after {
  content: ''; flex: 1; height: 1px;
  background: linear-gradient(90deg, var(--border), transparent);
}
.wk-section-label::before {
  background: linear-gradient(270deg, var(--border), transparent);
}

.wk-sec { margin-bottom: 20px; }

/* ═══════════════════════════════════════
   TENTANG PROYEK — SOFT CARDS
═══════════════════════════════════════ */
.wk-feature {
  display: grid;
  grid-template-columns: 1.1fr 1fr 1fr;
  gap: 18px;
  margin-bottom: 72px;
}

.wk-feature-col {
  padding: 36px 30px;
  border-radius: var(--radius);
  transition: transform .25s ease, box-shadow .25s ease;
}
.wk-feature-col:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-hover);
}

/* Kolom merah utama */
.wk-feature-col:first-child {
  background: linear-gradient(150deg, #c0392b 0%, #8b1a0f 100%);
  color: #fff;
  box-shadow: 0 8px 32px rgba(192,57,43,0.35);
}
.wk-feature-col:first-child h3 {
  font-family: var(--serif);
  font-size: 26px; font-weight: 600;
  line-height: 1.2; margin: 0 0 16px;
  color: #fff;
}
.wk-feature-col:first-child h3 em {
  font-style: italic; font-weight: 400;
  color: #fecaca;
}
.wk-feature-col:first-child p {
  font-size: 14.5px; line-height: 1.8;
  color: rgba(255,255,255,.82);
  font-weight: 300; margin: 0;
}
.wk-feature-tag {
  display: inline-block;
  font-size: 10px; font-weight: 700;
  letter-spacing: 2px; text-transform: uppercase;
  background: rgba(255,255,255,.18);
  color: rgba(255,255,255,.9);
  padding: 5px 12px; border-radius: 100px;
  margin-bottom: 20px;
}

/* Kolom putih lainnya */
.wk-feature-col:not(:first-child) {
  background: var(--white);
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
}
.wk-feature-col:not(:first-child) h3 {
  font-family: var(--serif);
  font-size: 20px; font-weight: 700;
  color: var(--dark); margin: 0 0 14px;
  line-height: 1.3;
}
.wk-feature-col:not(:first-child) p {
  font-size: 14.5px; line-height: 1.8;
  color: var(--mid); font-weight: 300;
  margin: 0;
}
.wk-info-tag {
  display: inline-block;
  font-size: 10px; font-weight: 700;
  letter-spacing: 1.8px; text-transform: uppercase;
  color: var(--red);
  background: var(--red-soft);
  padding: 4px 10px; border-radius: 100px;
  margin-bottom: 16px;
}

/* ═══════════════════════════════════════
   VISI & MISI — SOFT SPLIT
═══════════════════════════════════════ */
.wk-vm-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
  margin-bottom: 72px;
}

.wk-vm-col {
  padding: 44px 40px;
  border-radius: var(--radius);
}

.wk-vm-col:first-child {
  background: var(--white);
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
}
.wk-vm-col:last-child {
  background: linear-gradient(135deg, var(--light) 0%, var(--white) 100%);
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
}

.wk-vm-tag {
  display: inline-block;
  font-size: 10px; font-weight: 700;
  letter-spacing: 2.5px; text-transform: uppercase;
  color: var(--red);
  background: var(--red-soft);
  padding: 5px 12px; border-radius: 100px;
  margin-bottom: 18px;
}

.wk-vm-col h3 {
  font-family: var(--serif);
  font-size: 26px; font-weight: 600;
  line-height: 1.2; margin: 0 0 18px;
  color: var(--dark);
}
.wk-vm-col h3 em { font-style: italic; font-weight: 400; color: var(--red); }

.wk-vm-col > p {
  font-size: 14.5px; line-height: 1.82;
  color: var(--mid); font-weight: 300;
  margin: 0 0 14px;
}

.wk-misi-list {
  list-style: none; margin: 0; padding: 0;
  display: flex; flex-direction: column; gap: 14px;
}
.wk-misi-list li {
  display: flex; align-items: flex-start; gap: 14px;
  font-size: 14.5px; color: var(--mid);
  line-height: 1.68; font-weight: 300;
}
.wk-misi-bullet {
  width: 22px; height: 22px; flex-shrink: 0;
  background: var(--red-soft);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  margin-top: 2px;
}
.wk-misi-bullet::before {
  content: '';
  width: 6px; height: 6px;
  background: var(--red);
  border-radius: 50%;
}

/* ═══════════════════════════════════════
   NILAI — MASONRY-STYLE SOFT CARDS
═══════════════════════════════════════ */
.wk-nilai-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  margin-bottom: 72px;
}

.wk-nilai-cell {
  padding: 30px 26px;
  border-radius: var(--radius-sm);
  background: var(--white);
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
  transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
  position: relative;
  overflow: hidden;
}
.wk-nilai-cell::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--red), transparent);
  opacity: 0;
  transition: opacity .25s ease;
}
.wk-nilai-cell:hover {
  transform: translateY(-5px);
  box-shadow: var(--shadow-hover);
  border-color: rgba(192,57,43,0.25);
}
.wk-nilai-cell:hover::before { opacity: 1; }

.wk-nilai-num {
  font-size: 10.5px; font-weight: 700;
  letter-spacing: 1.5px; text-transform: uppercase;
  color: var(--red);
  opacity: 0.7;
  margin-bottom: 12px;
}
.wk-nilai-cell h4 {
  font-family: var(--serif);
  font-size: 21px; font-weight: 700;
  color: var(--dark); margin: 0 0 10px;
}
.wk-nilai-cell p {
  font-size: 13.5px; line-height: 1.75;
  color: var(--mid); font-weight: 300; margin: 0;
}

/* ═══════════════════════════════════════
   TECH STACK — PILL TAGS (softer)
═══════════════════════════════════════ */
.wk-tech-wrap {
  display: flex; flex-wrap: wrap; gap: 10px;
  margin-bottom: 72px;
}

.wk-tech-tag {
  display: inline-flex; align-items: center; gap: 9px;
  padding: 11px 20px;
  background: var(--white);
  border: 1.5px solid var(--border);
  border-radius: 100px;
  font-size: 14px; font-weight: 500;
  color: var(--mid);
  box-shadow: var(--shadow);
  transition: all .2s ease;
  cursor: default;
}
.wk-tech-tag:hover {
  border-color: var(--red);
  color: var(--red);
  background: var(--red-soft);
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(192,57,43,0.15);
}
.wk-tech-tag span { font-size: 16px; }

/* ═══════════════════════════════════════
   FITUR — 2-COL SOFT PANELS
═══════════════════════════════════════ */
.wk-fitur-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
  margin-bottom: 72px;
}

.wk-fitur-col {
  padding: 36px 32px;
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
}

.wk-fitur-col h4 {
  font-size: 10.5px; font-weight: 700;
  letter-spacing: 2px; text-transform: uppercase;
  color: var(--red);
  margin: 0 0 20px;
  padding-bottom: 16px;
  border-bottom: 1px solid var(--border);
  display: flex; align-items: center; gap: 10px;
}
.wk-fitur-col h4::before {
  content: '';
  width: 20px; height: 2px;
  background: var(--red);
  border-radius: 2px;
}

.wk-fitur-list {
  list-style: none; margin: 0; padding: 0;
  display: flex; flex-direction: column; gap: 0;
}
.wk-fitur-list li {
  display: flex; align-items: center; gap: 12px;
  font-size: 14.5px; color: var(--mid); font-weight: 400;
  padding: 12px 0;
  border-bottom: 1px solid var(--border);
  transition: color .18s;
}
.wk-fitur-list li:last-child { border-bottom: none; padding-bottom: 0; }
.wk-fitur-list li:hover { color: var(--dark); }

.wk-fitur-dot {
  width: 6px; height: 6px; flex-shrink: 0;
  background: var(--red);
  border-radius: 50%;
  opacity: 0.7;
}

/* ═══════════════════════════════════════
   KATEGORI — PILL TAGS
═══════════════════════════════════════ */
.wk-kat-wrap {
  display: flex; flex-wrap: wrap; gap: 10px;
  margin-bottom: 72px;
}

.wk-kat-pill {
  padding: 10px 22px;
  background: var(--white);
  border: 1.5px solid var(--border);
  border-radius: 100px;
  font-size: 13.5px; font-weight: 500;
  color: var(--mid); text-decoration: none;
  box-shadow: var(--shadow);
  transition: all .2s ease;
}
.wk-kat-pill:hover {
  background: var(--red);
  border-color: var(--red);
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(192,57,43,0.3);
}

/* ═══════════════════════════════════════
   CTA — WARMER DESIGN
═══════════════════════════════════════ */
.wk-cta {
  position: relative;
  border-radius: var(--radius);
  padding: 60px 56px;
  display: grid;
  grid-template-columns: 1fr auto;
  align-items: center;
  gap: 40px;
  margin-bottom: 72px;
  overflow: hidden;
  background: linear-gradient(135deg, #1a1210 0%, #2c1510 60%, #1a0e0c 100%);
  box-shadow: 0 16px 48px rgba(0,0,0,0.25);
}

/* Decorative blob */
.wk-cta::before {
  content: '';
  position: absolute;
  top: -60px; right: -40px;
  width: 280px; height: 280px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(192,57,43,0.3) 0%, transparent 70%);
  pointer-events: none;
}
.wk-cta::after {
  content: '';
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 5px;
  background: linear-gradient(180deg, #c0392b, #8b1a0f);
  border-radius: var(--radius) 0 0 var(--radius);
}

.wk-cta-kicker {
  font-size: 10.5px; font-weight: 700;
  letter-spacing: 2.5px; text-transform: uppercase;
  color: rgba(252,165,165,0.9); margin-bottom: 14px; display: block;
}
.wk-cta h3 {
  font-family: var(--serif);
  font-size: 30px; font-weight: 700;
  color: #fff; margin: 0 0 12px; line-height: 1.2;
}
.wk-cta h3 em { font-style: italic; font-weight: 400; color: #fca5a5; }
.wk-cta p {
  font-size: 15.5px; color: rgba(255,255,255,.5);
  font-weight: 300; margin: 0; line-height: 1.65;
}

.wk-cta-btn {
  display: inline-flex; align-items: center; gap: 10px;
  padding: 17px 34px;
  background: linear-gradient(135deg, #c0392b, #e05c4e);
  color: #fff;
  border-radius: 100px;
  font-size: 15px; font-weight: 600;
  text-decoration: none;
  white-space: nowrap;
  transition: all .25s ease;
  letter-spacing: .3px;
  box-shadow: 0 6px 24px rgba(192,57,43,0.4);
}
.wk-cta-btn:hover {
  background: linear-gradient(135deg, #e05c4e, #c0392b);
  transform: translateY(-3px);
  box-shadow: 0 14px 36px rgba(192,57,43,0.5);
}

/* ═══════════════════════════════════════
   KONTAK — SOFT CARDS
═══════════════════════════════════════ */
.wk-kontak-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  margin-bottom: 72px;
}

.wk-kontak-cell {
  padding: 30px 26px;
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  box-shadow: var(--shadow);
  display: flex; align-items: flex-start; gap: 18px;
  transition: transform .25s, box-shadow .25s;
}
.wk-kontak-cell:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-hover);
}

.wk-kontak-ico {
  width: 44px; height: 44px; flex-shrink: 0;
  background: linear-gradient(135deg, #c0392b, #8b1a0f);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 18px;
  box-shadow: 0 4px 14px rgba(192,57,43,0.35);
}

.wk-kontak-cell h5 {
  font-size: 10px; font-weight: 700;
  letter-spacing: 2px; text-transform: uppercase;
  color: var(--muted); margin: 0 0 6px;
}
.wk-kontak-cell p {
  font-size: 14.5px; font-weight: 500;
  color: var(--dark); margin: 0; line-height: 1.4;
}

/* ═══════════════════════════════════════
   FOOTER ROW
═══════════════════════════════════════ */
.wk-footer-row {
  display: flex; align-items: center;
  justify-content: space-between; flex-wrap: wrap; gap: 14px;
  padding-top: 28px;
  border-top: 1px solid var(--border);
}

.wk-back-btn {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 11px 24px;
  background: var(--white);
  border: 1.5px solid var(--border);
  border-radius: 100px;
  font-size: 13.5px; font-weight: 600;
  color: var(--dark); text-decoration: none;
  box-shadow: var(--shadow);
  transition: all .2s ease;
}
.wk-back-btn:hover {
  border-color: var(--red);
  color: var(--red);
  transform: translateX(-3px);
  box-shadow: var(--shadow-hover);
}

.wk-footer-note {
  font-size: 12.5px; color: var(--muted); font-style: italic;
}

/* ═══════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════ */
@media (max-width: 860px) {
  .wk-hero { grid-template-columns: 1fr; gap: 32px; }
  .wk-hero-aside { padding: 28px 24px; }
  .wk-feature { grid-template-columns: 1fr; }
  .wk-vm-grid { grid-template-columns: 1fr; }
  .wk-nilai-grid { grid-template-columns: 1fr 1fr; }
  .wk-kontak-grid { grid-template-columns: 1fr; }
  .wk-cta { grid-template-columns: 1fr; padding: 40px 32px; }
  .wk-fitur-grid { grid-template-columns: 1fr; }
}

@media (max-width: 540px) {
  .wk-nilai-grid { grid-template-columns: 1fr; }
  .wk-hero h1 { font-size: 36px; }
  .wk-about { padding: 0 16px 80px; }
  .wk-cta { padding: 32px 24px; }
}
</style>

<div class="wk-about">

  <!-- Breadcrumb -->
  <nav class="wk-crumb">
    <a href="index.php">Beranda</a>
    <span>›</span>
    <span>Tentang Kami</span>
  </nav>

  <!-- ════ HERO ════ -->
  <div class="wk-hero">
    <div class="wk-hero-main">
      <div class="wk-hero-kicker">Portal Berita Digital · SMK Negeri 6 Surakarta</div>
      <h1>Warta<em>Kita</em> —<br>Berita untuk<br>Semua</h1>
      <p class="wk-hero-lead">
        Platform berita digital yang lahir dari ruang kelas, dirancang untuk menghadirkan informasi yang akurat, terstruktur, dan bermanfaat bagi seluruh pembaca Indonesia.
      </p>
    </div>
    <div class="wk-hero-aside">
      <blockquote>
        Informasi yang baik adalah fondasi dari masyarakat yang cerdas dan kritis.
      </blockquote>
      <cite>— Redaksi WartaKita, <?= date('Y') ?></cite>
    </div>
  </div>

  <!-- Meta Bar -->
  <div class="wk-meta-bar">
    <div>Surakarta, Jawa Tengah · Indonesia</div>
    <div>Proyek Penilaian Akhir · SMK Negeri 6 Surakarta · <span><?= date('Y') ?></span></div>
  </div>

  <!-- ════ TENTANG PROYEK ════ -->
  <div class="wk-sec">
    <div class="wk-section-label"><h2>Tentang Proyek</h2></div>
  </div>

  <div class="wk-feature">
    <div class="wk-feature-col">
      <span class="wk-feature-tag">Latar Belakang</span>
      <h3>Dari Ruang Kelas ke <em>Dunia Digital</em></h3>
      <p>WartaKita adalah website portal berita yang dibuat sebagai media pembelajaran sekaligus sarana untuk mengaplikasikan teori yang telah dipelajari dalam pembuatan website.</p>
    </div>
    <div class="wk-feature-col">
      <span class="wk-info-tag">Status Proyek</span>
      <h3>Proyek Akhir Penilaian Sekolah</h3>
      <p>Dikembangkan secara penuh oleh siswa SMK sebagai implementasi kurikulum pengembangan web, menggabungkan konsep desain web, pengelolaan konten, serta penulisan berita yang informatif.</p>
    </div>
    <div class="wk-feature-col">
      <span class="wk-info-tag">Institusi</span>
      <h3>SMK Negeri 6 Surakarta</h3>
      <p>Program Keahlian Pengembangan Perangkat Lunak & Gim (PPLG). Website ini dirancang, dikembangkan, dan dipublikasikan pada tahun <?= date('Y') ?>.</p>
    </div>
  </div>

  <!-- ════ VISI & MISI ════ -->
  <div class="wk-sec">
    <div class="wk-section-label"><h2>Visi &amp; Misi</h2></div>
  </div>

  <div class="wk-vm-grid">
    <div class="wk-vm-col">
      <span class="wk-vm-tag">Visi</span>
      <h3>Menjadi portal berita digital yang <em>terpercaya</em> dan bermanfaat</h3>
      <p>WartaKita hadir dengan visi menjadi platform berita digital yang informatif, terpercaya, dan bermanfaat bagi seluruh pembaca, khususnya di lingkungan pelajar dan masyarakat Indonesia.</p>
      <p>Didukung oleh semangat belajar dan inovasi, WartaKita berkomitmen untuk terus berkembang seiring dengan kebutuhan informasi masyarakat digital Indonesia.</p>
    </div>
    <div class="wk-vm-col">
      <span class="wk-vm-tag">Misi</span>
      <h3>Langkah nyata menuju jurnalisme pelajar</h3>
      <ul class="wk-misi-list">
        <li><span class="wk-misi-bullet"></span>Menyajikan berita yang akurat, faktual, dan mudah dipahami oleh semua kalangan pembaca</li>
        <li><span class="wk-misi-bullet"></span>Mengaplikasikan ilmu desain dan pengembangan web secara nyata dalam lingkungan produksi</li>
        <li><span class="wk-misi-bullet"></span>Melatih kemampuan penulisan berita yang terstruktur, informatif, dan bertanggung jawab</li>
        <li><span class="wk-misi-bullet"></span>Mendukung kegiatan belajar berbasis proyek nyata yang relevan dengan dunia industri</li>
        <li><span class="wk-misi-bullet"></span>Membangun ekosistem informasi yang sehat, edukatif, dan bebas dari konten menyesatkan</li>
      </ul>
    </div>
  </div>

  <!-- ════ NILAI REDAKSI ════ -->
  <div class="wk-sec">
    <div class="wk-section-label"><h2>Nilai Redaksi</h2></div>
  </div>

  <div class="wk-nilai-grid">
    <div class="wk-nilai-cell">
      <div class="wk-nilai-num">Prinsip 01</div>
      <h4>Akurasi</h4>
      <p>Setiap informasi yang disajikan berdasarkan fakta dan sumber yang dapat dipertanggungjawabkan kepada pembaca.</p>
    </div>
    <div class="wk-nilai-cell">
      <div class="wk-nilai-num">Prinsip 02</div>
      <h4>Berimbang</h4>
      <p>Menyampaikan berita secara objektif dari berbagai sudut pandang tanpa memihak salah satu pihak manapun.</p>
    </div>
    <div class="wk-nilai-cell">
      <div class="wk-nilai-num">Prinsip 03</div>
      <h4>Edukatif</h4>
      <p>Konten yang disajikan mengandung nilai informasi dan edukasi yang nyata bagi kehidupan para pembaca.</p>
    </div>
    <div class="wk-nilai-cell">
      <div class="wk-nilai-num">Prinsip 04</div>
      <h4>Tanggung Jawab</h4>
      <p>Bertanggung jawab penuh atas setiap konten yang dipublikasikan dan terbuka terhadap koreksi apabila diperlukan.</p>
    </div>
    <div class="wk-nilai-cell">
      <div class="wk-nilai-num">Prinsip 05</div>
      <h4>Aktual</h4>
      <p>Menghadirkan berita dan informasi yang relevan, terkini, serta up to date bagi kebutuhan pembaca.</p>
    </div>
    <div class="wk-nilai-cell">
      <div class="wk-nilai-num">Prinsip 06</div>
      <h4>Inovatif</h4>
      <p>Terus belajar dan berinovasi dalam penyajian konten maupun pengembangan teknologi platform berita.</p>
    </div>
  </div>

  <!-- ════ TEKNOLOGI ════ -->
  <div class="wk-sec">
    <div class="wk-section-label"><h2>Teknologi yang Digunakan</h2></div>
  </div>

  <div class="wk-tech-wrap">
    <div class="wk-tech-tag"><span>🐘</span> PHP</div>
    <div class="wk-tech-tag"><span>🗄️</span> MySQL</div>
    <div class="wk-tech-tag"><span>🌐</span> HTML5 &amp; CSS3</div>
    <div class="wk-tech-tag"><span>⚡</span> JavaScript</div>
    <div class="wk-tech-tag"><span>🦅</span> Apache</div>
    <div class="wk-tech-tag"><span>🛠️</span> Laragon</div>
    <div class="wk-tech-tag"><span>🔐</span> PHP Session</div>
    <div class="wk-tech-tag"><span>📱</span> Responsive CSS</div>
  </div>

  <!-- ════ FITUR ════ -->
  <div class="wk-sec">
    <div class="wk-section-label"><h2>Fitur Website</h2></div>
  </div>

  <div class="wk-fitur-grid">
    <div class="wk-fitur-col">
      <h4>Konten &amp; Berita</h4>
      <ul class="wk-fitur-list">
        <li><span class="wk-fitur-dot"></span>Publikasi &amp; manajemen artikel berita</li>
        <li><span class="wk-fitur-dot"></span>Kategori berita terstruktur</li>
        <li><span class="wk-fitur-dot"></span>Pencarian berita secara real-time</li>
        <li><span class="wk-fitur-dot"></span>Halaman detail berita lengkap</li>
        <li><span class="wk-fitur-dot"></span>Berita terkait &amp; rekomendasi</li>
      </ul>
    </div>
    <div class="wk-fitur-col">
      <h4>Pengguna &amp; Sistem</h4>
      <ul class="wk-fitur-list">
        <li><span class="wk-fitur-dot"></span>Sistem login &amp; registrasi pengguna</li>
        <li><span class="wk-fitur-dot"></span>Panel admin pengelolaan konten</li>
        <li><span class="wk-fitur-dot"></span>Sistem komentar pembaca</li>
        <li><span class="wk-fitur-dot"></span>Mode gelap (Dark Mode)</li>
        <li><span class="wk-fitur-dot"></span>Tampilan responsif &amp; mobile-friendly</li>
      </ul>
    </div>
  </div>

  <!-- ════ KATEGORI ════ -->
  <div class="wk-sec">
    <div class="wk-section-label"><h2>Kategori Berita</h2></div>
  </div>

  <div class="wk-kat-wrap">
    <?php
    $kategori = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");
    while($kat = $kategori->fetch_assoc()):
    ?>
    <a href="index.php?kategori=<?= $kat['id'] ?>" class="wk-kat-pill">
      <?= htmlspecialchars($kat['nama_kategori']) ?>
    </a>
    <?php endwhile; ?>
  </div>

  <!-- ════ CTA ════ -->
  <div class="wk-cta">
    <div class="wk-cta-left">
      <span class="wk-cta-kicker">Bergabung Bersama Kami</span>
      <h3>Ingin Ikut <em>Berkontribusi</em>?</h3>
      <p>Daftarkan diri kamu dan mulai bagikan berita atau artikel yang informatif. Jadilah bagian dari gerakan jurnalisme pelajar bersama WartaKita.</p>
    </div>
    <div class="wk-cta-right">
      <a href="register.php" class="wk-cta-btn">✍️ &nbsp;Daftar Sekarang</a>
    </div>
  </div>

  <!-- ════ KONTAK ════ -->
  <div class="wk-sec">
    <div class="wk-section-label"><h2>Kontak Redaksi</h2></div>
  </div>

  <div class="wk-kontak-grid">
    <div class="wk-kontak-cell">
      <div class="wk-kontak-ico">📧</div>
      <div>
        <h5>Email</h5>
        <p>imgurlsgaby@gmail.com</p>
      </div>
    </div>
    <div class="wk-kontak-cell">
      <div class="wk-kontak-ico">📱</div>
      <div>
        <h5>WhatsApp</h5>
        <p>+62 856 0023 6779</p>
      </div>
    </div>
    <div class="wk-kontak-cell">
      <div class="wk-kontak-ico">📍</div>
      <div>
        <h5>Lokasi</h5>
        <p>Surakarta, Jawa Tengah, Indonesia</p>
      </div>
    </div>
  </div>

  <!-- ════ FOOTER ROW ════ -->
  <div class="wk-footer-row">
    <a href="index.php" class="wk-back-btn">← Kembali ke Beranda</a>
    <p class="wk-footer-note">© <?= date('Y') ?> WartaKita · Proyek Penilaian Akhir · SMK Negeri 6 Surakarta</p>
  </div>

</div>

<?php include 'footer.php'; ?>