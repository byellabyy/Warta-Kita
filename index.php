<?php
include 'config/koneksi.php';
include 'header.php';

$search    = isset($_GET['search'])   ? trim($_GET['search'])    : '';
$katFilter = isset($_GET['kategori']) ? intval($_GET['kategori']): 0;

$perPage    = 8;
$page       = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset     = ($page - 1) * $perPage;
$isFiltered = !empty($search) || $katFilter > 0;
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;0,900;1,700&family=Barlow+Condensed:wght@600;700;800;900&family=DM+Sans:wght@400;500;600&display=swap');

/* ══ LIGHT MODE TOKENS ══ */
:root {
  --red:      #dc2626;
  --red-dk:   #991b1b;
  --blue:     #1d4ed8;
  --ink:      #0f172a;
  --card-bg:  #ffffff;
  --page-bg:  #f8fafc;
  --smoke:    #f8fafc;
  --mist:     #f1f5f9;
  --txt-head: #0f172a;
  --txt-body: #1e293b;
  --txt-meta: #64748b;
  --txt-light:#94a3b8;
  --border:   #e2e8f0;
  --muted:    #64748b;
  --light:    #94a3b8;
  --shadow-card: 0 2px 12px rgba(0,0,0,.06);
  --shadow-hover:0 10px 32px rgba(0,0,0,.12);
}

/* ══ DARK MODE TOKENS ══ */
body.dark {
  --ink:      #f1f5f9;
  --card-bg:  #1a2332;
  --page-bg:  #0a0f1e;
  --smoke:    #1a2332;
  --mist:     #253549;
  --txt-head: #f1f5f9;
  --txt-body: #e2e8f0;
  --txt-meta: #94a3b8;
  --txt-light:#64748b;
  --border:   #334155;
  --muted:    #94a3b8;
  --light:    #64748b;
  --shadow-card: 0 2px 16px rgba(0,0,0,.3);
  --shadow-hover:0 10px 32px rgba(0,0,0,.5);
}

.wk-page {
  max-width: 1320px;
  margin: 0 auto;
  padding: 0 24px 100px;
  background: var(--page-bg);
  min-height: 100vh;
  transition: background .3s ease;
}

/* ══ SECTION HEADER ══ */
.wk-sec-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin: 48px 0 24px;
  gap: 16px;
}
.wk-sec-title {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 22px;
  font-weight: 900;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--txt-head);
  display: flex;
  align-items: center;
  gap: 12px;
  white-space: nowrap;
}
.wk-sec-title::before {
  content: '';
  display: inline-block;
  width: 6px;
  height: 24px;
  background: var(--red);
  border-radius: 3px;
  flex-shrink: 0;
}
.wk-sec-divider { flex: 1; height: 1px; background: var(--border); margin: 0 16px; }
.wk-sec-link {
  font-family: 'DM Sans', sans-serif;
  font-size: 12px;
  font-weight: 600;
  color: var(--txt-meta);
  text-decoration: none;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  transition: color .2s;
  white-space: nowrap;
}
.wk-sec-link:hover { color: var(--red); }


/* ══════════════════════════════════════════════════════
   SECTION 1 — HERO TRENDING
══════════════════════════════════════════════════════ */
.hero-zone {
  display: grid;
  grid-template-columns: 55% 1fr;
  grid-template-rows: repeat(3, 149px);
  gap: 4px;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 12px 48px rgba(0,0,0,.15);
  height: 451px;
}
.hero-main {
  grid-column: 1;
  grid-row: 1 / 4;
  position: relative;
  overflow: hidden;
  display: block;
  text-decoration: none;
}
.hero-main img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center top;
  transition: transform .8s ease;
}
.hero-main:hover img { transform: scale(1.04); }
.hero-main-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(0,0,0,.92) 0%, rgba(0,0,0,.3) 55%, transparent 100%);
}
.hero-main-body {
  position: absolute;
  bottom: 0; left: 0; right: 0;
  padding: 28px 26px;
}
.hero-tag {
  display: inline-block;
  background: var(--red);
  color: #fff;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  padding: 4px 12px;
  border-radius: 4px;
  margin-bottom: 10px;
}
.hero-main-title {
  font-family: 'Playfair Display', serif;
  font-size: 22px;
  font-weight: 900;
  color: #fff;
  line-height: 1.25;
  margin: 0 0 10px;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-shadow: 0 2px 8px rgba(0,0,0,.5);
}
.hero-main-meta {
  display: flex;
  gap: 14px;
  font-family: 'DM Sans', sans-serif;
  font-size: 11px;
  color: rgba(255,255,255,.7);
}

.hero-sub {
  position: relative;
  overflow: hidden;
  display: block;
  text-decoration: none;
}
.hero-sub img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  transition: transform .5s, opacity .5s;
  opacity: .7;
}
.hero-sub:hover img { transform: scale(1.05); opacity: .88; }
.hero-sub-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(0,0,0,.88) 0%, rgba(0,0,0,.1) 60%, transparent 100%);
  padding: 14px;
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
}
.hero-sub-tag {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 9px;
  font-weight: 800;
  letter-spacing: 1px;
  text-transform: uppercase;
  color: #93c5fd;
  margin-bottom: 4px;
}
.hero-sub-title {
  font-family: 'Playfair Display', serif;
  font-size: 12px;
  font-weight: 700;
  color: #fff;
  line-height: 1.35;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.hero-sub-meta { font-size: 10px; color: rgba(255,255,255,.45); margin-top: 4px; }


/* ══ TICKER ══ */
.wk-ticker {
  display: flex;
  align-items: center;
  gap: 0;
  background: #0f172a;
  border-radius: 10px;
  overflow: hidden;
  margin: 16px 0 0;
  border: 1px solid rgba(255,255,255,.06);
}
body.dark .wk-ticker { background: #0a0f1e; border-color: var(--border); }
.wk-ticker-label {
  background: var(--red);
  color: #fff;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  padding: 10px 18px;
  white-space: nowrap;
  flex-shrink: 0;
}
.wk-ticker-track { flex: 1; overflow: hidden; padding: 0 20px; }
.wk-ticker-text {
  font-family: 'DM Sans', sans-serif;
  font-size: 13px;
  font-weight: 500;
  color: rgba(255,255,255,.8);
  white-space: nowrap;
  display: inline-block;
  animation: wkTicker 30s linear infinite;
}
@keyframes wkTicker {
  0%   { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}


/* ══ KATEGORI STRIP ══ */
.kat-strip {
  display: flex;
  gap: 10px;
  overflow-x: auto;
  padding: 4px 0 12px;
  scrollbar-width: none;
}
.kat-strip::-webkit-scrollbar { display: none; }
.kat-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 18px;
  background: var(--card-bg);
  border: 1.5px solid var(--border);
  border-radius: 100px;
  font-family: 'DM Sans', sans-serif;
  font-size: 13px;
  font-weight: 600;
  color: var(--txt-body);
  text-decoration: none;
  white-space: nowrap;
  transition: all .2s;
  flex-shrink: 0;
}
.kat-pill:hover { border-color: var(--red); color: var(--red); background: rgba(220,38,38,.08); }
.kat-pill.active { background: var(--red); border-color: var(--red); color: #fff !important; }


/* ══════════════════════════════════════════════════════
   SECTION 2 — KILAS WARTA + SIDEBAR
══════════════════════════════════════════════════════ */
.wk-content-row {
  display: grid;
  grid-template-columns: 1fr 320px;
  gap: 32px;
  align-items: start; /* FIXED: ganti dari stretch supaya sidebar tidak melar */
}

/* Featured big card */
.kwfeat {
  display: block;
  text-decoration: none;
  color: inherit;
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: 16px;
  overflow: hidden;
  box-shadow: var(--shadow-card);
  transition: transform .25s, box-shadow .25s;
  margin-bottom: 12px; /* FIXED: dikurangi dari 16px */
}
.kwfeat:hover { transform: translateY(-4px); box-shadow: var(--shadow-hover); }
.kwfeat-img {
  height: 240px;
  overflow: hidden;
  position: relative;
}
.kwfeat-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center top;
  transition: transform .5s;
}
.kwfeat:hover .kwfeat-img img { transform: scale(1.04); }
.kwfeat-badge {
  position: absolute;
  top: 14px; left: 14px;
  background: var(--red);
  color: #fff;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 1px;
  text-transform: uppercase;
  padding: 4px 12px;
  border-radius: 5px;
}
.kwfeat-body { padding: 20px 22px 22px; }
.kwfeat-title {
  font-family: 'Playfair Display', serif;
  font-size: 20px;
  font-weight: 800;
  color: var(--txt-head);
  line-height: 1.3;
  margin: 0 0 10px;
  transition: color .2s;
}
.kwfeat:hover .kwfeat-title { color: var(--red); }
.kwfeat-excerpt {
  font-family: 'DM Sans', sans-serif;
  font-size: 13px;
  color: var(--txt-meta);
  line-height: 1.6;
  margin: 0 0 14px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.kwfeat-meta {
  display: flex;
  gap: 16px;
  font-size: 12px;
  color: var(--txt-light);
  border-top: 1px solid var(--border);
  padding-top: 12px;
}

/* ══ Mini cards — FIXED: ukuran seragam semua card ══ */
.mini-list {
  display: grid;
  grid-template-columns: 1fr 1fr;
  grid-auto-rows: 1fr; /* FIXED: semua baris sama tinggi */
  gap: 12px;
}
.mini-card {
  display: flex;
  flex-direction: column;
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: 12px;
  overflow: hidden;
  text-decoration: none;
  color: inherit;
  transition: transform .2s, box-shadow .2s, border-color .2s;
  box-shadow: var(--shadow-card);
  height: 100%; /* FIXED: isi penuh tinggi baris */
}
.mini-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-hover); border-color: rgba(220,38,38,.4); }
.mini-img {
  height: 150px; /* FIXED: tinggi foto seragam */
  flex-shrink: 0;
  overflow: hidden;
}
.mini-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center top; /* FIXED: prioritaskan area atas (wajah/subjek) */
  transition: transform .4s;
  display: block;
}
.mini-card:hover .mini-img img { transform: scale(1.07); }
.mini-body {
  padding: 10px 12px 12px;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 4px;
}
.mini-cat {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 10px; font-weight: 700;
  letter-spacing: 1px; text-transform: uppercase;
  color: var(--red);
}
.mini-title {
  font-family: 'Playfair Display', serif;
  font-size: 13px; font-weight: 700;
  color: var(--txt-head); line-height: 1.4;
  flex: 1;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  transition: color .2s;
}
.mini-card:hover .mini-title { color: var(--red); }
.mini-date {
  font-size: 10px;
  color: var(--txt-light);
  margin-top: auto;
  padding-top: 6px;
  border-top: 1px solid var(--border);
}

/* ══ Sidebar — FIXED: sticky supaya tidak ada space kosong ══ */
.wk-sidebar {
  display: flex;
  flex-direction: column;
  gap: 14px; /* FIXED: dikurangi agar total tinggi sidebar lebih pendek */
  position: sticky;
  top: 80px;
}
.sidebar-box {
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: 14px;
  overflow: hidden;
  box-shadow: var(--shadow-card);
}
.sidebar-box-head {
  background: #0f172a;
  padding: 10px 16px; /* FIXED: lebih kecil dari 12px 18px */
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 12px; font-weight: 800;
  letter-spacing: 1.5px; text-transform: uppercase;
  color: #fff;
}
body.dark .sidebar-box-head { background: #000814; }
.sidebar-rank-item {
  display: grid;
  grid-template-columns: 40px 1fr;
  border-bottom: 1px solid var(--border);
  text-decoration: none; color: inherit;
  transition: background .2s;
}
.sidebar-rank-item:last-child { border-bottom: none; }
.sidebar-rank-item:hover { background: var(--mist); }
.sidebar-num {
  display: flex; align-items: center; justify-content: center;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 18px; font-weight: 900;
  color: var(--border);
  border-right: 1px solid var(--border);
  padding: 10px 0; /* FIXED: dikurangi dari 14px */
  transition: color .2s;
}
.sidebar-rank-item:hover .sidebar-num { color: var(--red); }
.sidebar-rank-body { padding: 9px 12px; } /* FIXED: dikurangi dari 12px 14px */
.sidebar-rank-cat { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: var(--red); margin-bottom: 3px; }
.sidebar-rank-title {
  font-family: 'Playfair Display', serif;
  font-size: 13px; font-weight: 700;
  color: var(--txt-head); line-height: 1.35;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  transition: color .2s;
}
.sidebar-rank-item:hover .sidebar-rank-title { color: var(--red); }
.sidebar-rank-date { font-size: 10px; color: var(--txt-light); margin-top: 4px; }

.sidebar-img-item {
  display: grid;
  grid-template-columns: 72px 1fr; /* FIXED: kolom foto lebih proporsional */
  border-bottom: 1px solid var(--border);
  text-decoration: none; color: inherit;
  transition: background .2s;
  min-height: 0; /* FIXED: cegah item melar */
}
.sidebar-img-item:last-child { border-bottom: none; }
.sidebar-img-item:hover { background: var(--mist); }
.sidebar-img-thumb {
  height: 64px; /* FIXED: lebih kecil agar card pendek */
  overflow: hidden;
  flex-shrink: 0;
  align-self: center; /* FIXED: foto center vertikal */
  margin: 6px 0 6px 8px; /* FIXED: sedikit margin agar tidak mepet */
  border-radius: 6px;
}
.sidebar-img-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center; /* FIXED: center agar foto tidak terpotong aneh */
  display: block;
  transition: transform .4s;
  border-radius: 6px;
}
.sidebar-img-item:hover .sidebar-img-thumb img { transform: scale(1.06); }
.sidebar-img-body { padding: 8px 12px 8px 10px; display: flex; flex-direction: column; justify-content: center; gap: 2px; }
.sidebar-img-title {
  font-family: 'Playfair Display', serif;
  font-size: 11.5px; font-weight: 700;
  color: var(--txt-head); line-height: 1.35;
  display: -webkit-box;
  -webkit-line-clamp: 2; /* FIXED: max 2 baris agar item lebih pendek */
  -webkit-box-orient: vertical;
  overflow: hidden;
  transition: color .2s;
}
.sidebar-img-item:hover .sidebar-img-title { color: var(--red); }
.sidebar-img-date { font-size: 10px; color: var(--txt-light); margin-top: 2px; }


/* ══════════════════════════════════════════════════════
   SECTION 3 — BERITA TERBARU (4-col grid)
══════════════════════════════════════════════════════ */
.latest-grid-4 {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  grid-auto-rows: 1fr; /* FIXED: semua card baris sama tinggi */
  gap: 16px;
}
.ltb-card {
  display: flex;
  flex-direction: column;
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: 12px;
  overflow: hidden;
  text-decoration: none;
  color: inherit;
  box-shadow: var(--shadow-card);
  transition: transform .25s, box-shadow .25s, border-color .25s;
  height: 100%; /* FIXED: isi penuh tinggi baris grid */
}
.ltb-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-hover); border-color: rgba(220,38,38,.35); }
.ltb-img {
  height: 170px; /* FIXED: tinggi foto seragam semua card */
  overflow: hidden;
  position: relative;
  flex-shrink: 0;
}
.ltb-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center top; /* FIXED: foto pas, prioritas atas */
  transition: transform .45s;
  display: block;
}
.ltb-card:hover .ltb-img img { transform: scale(1.06); }
.ltb-badge {
  position: absolute;
  top: 8px; left: 8px;
  background: var(--red);
  color: #fff;
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 9px; font-weight: 800;
  letter-spacing: .8px; text-transform: uppercase;
  padding: 3px 9px; border-radius: 4px;
}
.ltb-body {
  padding: 13px 14px 15px;
  flex: 1;
  display: flex;
  flex-direction: column;
}
.ltb-title {
  font-family: 'Playfair Display', serif;
  font-size: 13.5px; font-weight: 700;
  color: var(--txt-head); line-height: 1.4;
  flex: 1; margin: 0 0 10px;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  transition: color .2s;
}
.ltb-card:hover .ltb-title { color: var(--red); }
.ltb-meta {
  display: flex;
  justify-content: space-between;
  font-family: 'DM Sans', sans-serif;
  font-size: 11px;
  color: var(--txt-light);
  border-top: 1px solid var(--border);
  padding-top: 10px;
  margin-top: auto; /* FIXED: meta selalu di bawah card */
}


/* ══════════════════════════════════════════════════════
   CATEGORY PAGE
══════════════════════════════════════════════════════ */
.cat-banner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  margin-bottom: 28px;
  padding: 20px 0 20px;
  border-bottom: 1px solid var(--border);
}
.cat-banner-bg, .cat-banner-pattern, .cat-banner-icon { display: none; }
.cat-banner-body { padding: 0; display: flex; align-items: center; gap: 20px; }
.cat-banner-label {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 10px; font-weight: 800;
  letter-spacing: 2px; text-transform: uppercase;
  color: var(--txt-meta);
  display: none;
}
.cat-banner-title {
  font-family: 'Playfair Display', serif;
  font-size: 28px; font-weight: 900;
  color: var(--txt-head); line-height: 1.1; margin: 0;
  display: flex; align-items: center; gap: 12px;
}
.cat-banner-title::before {
  content: '';
  display: inline-block;
  width: 5px; height: 28px;
  background: var(--red);
  border-radius: 3px;
  flex-shrink: 0;
}
.cat-banner-title em { font-style: italic; color: var(--red); }
.cat-banner-count {
  font-family: 'DM Sans', sans-serif;
  font-size: 12px; font-weight: 500;
  color: var(--txt-meta);
  background: var(--mist);
  border: 1px solid var(--border);
  border-radius: 100px;
  padding: 4px 14px;
  white-space: nowrap;
  align-self: center;
}

.cat-hero-row {
  display: grid;
  grid-template-columns: 1fr 340px;
  gap: 16px;
  margin-bottom: 20px;
  align-items: stretch;
}

.cat-hero-card {
  display: flex;
  flex-direction: column;
  text-decoration: none;
  border-radius: 16px;
  overflow: hidden;
  background: var(--card-bg);
  border: 1px solid var(--border);
  box-shadow: var(--shadow-card);
  transition: transform .25s, box-shadow .25s;
}
.cat-hero-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-hover); }

.cat-hero-img {
  height: 260px;
  overflow: hidden;
  position: relative;
  flex-shrink: 0;
}
.cat-hero-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center top;
  transition: transform .5s;
  display: block;
}
.cat-hero-card:hover .cat-hero-img img { transform: scale(1.04); }

.cat-hero-body {
  padding: 18px 20px 20px;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.cat-hero-body .hero-tag { align-self: flex-start; }
.cat-hero-title {
  font-family: 'Playfair Display', serif;
  font-size: 20px; font-weight: 800;
  color: var(--txt-head); line-height: 1.3;
  margin: 0;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  transition: color .2s;
}
.cat-hero-card:hover .cat-hero-title { color: var(--red); }
.cat-hero-meta {
  display: flex;
  gap: 14px;
  font-family: 'DM Sans', sans-serif;
  font-size: 12px;
  color: var(--txt-meta);
  border-top: 1px solid var(--border);
  padding-top: 10px;
  margin-top: auto;
}

.cat-stack { display: flex; flex-direction: column; gap: 10px; }
.cat-stack-item {
  display: grid;
  grid-template-columns: 110px 1fr;
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: 12px;
  overflow: hidden;
  text-decoration: none; color: inherit;
  transition: transform .2s, box-shadow .2s, border-color .2s;
  box-shadow: var(--shadow-card);
  flex: 1;
}
.cat-stack-item:hover { transform: translateY(-2px); box-shadow: var(--shadow-hover); border-color: rgba(220,38,38,.35); }
.cat-si-img { overflow: hidden; }
.cat-si-img img {
  width: 100%;
  height: 100%;
  min-height: 110px;
  object-fit: cover;
  object-position: center top;
  transition: transform .4s;
  display: block;
}
.cat-stack-item:hover .cat-si-img img { transform: scale(1.07); }
.cat-si-body { padding: 12px 14px; display: flex; flex-direction: column; justify-content: center; gap: 5px; }
.cat-si-tag {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 9.5px; font-weight: 800;
  letter-spacing: 1px; text-transform: uppercase;
  color: var(--red);
}
.cat-si-title {
  font-family: 'Playfair Display', serif;
  font-size: 13px; font-weight: 700;
  color: var(--txt-head); line-height: 1.4;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  transition: color .2s;
}
.cat-stack-item:hover .cat-si-title { color: var(--red); }
.cat-si-date { font-size: 10px; color: var(--txt-light); }

.cat-more-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  grid-auto-rows: 1fr;
  gap: 16px;
}

.cat-sep { display: flex; align-items: center; gap: 16px; margin: 28px 0 20px; }
.cat-sep-line { flex: 1; height: 1px; background: var(--border); }
.cat-sep-label {
  font-family: 'Barlow Condensed', sans-serif;
  font-size: 11px; font-weight: 800;
  letter-spacing: 1.5px; text-transform: uppercase;
  color: var(--txt-meta); white-space: nowrap;
  padding: 4px 16px;
  border: 1px solid var(--border); border-radius: 100px;
}

.search-result-banner {
  display: grid;
  grid-template-columns: 1fr auto;
  align-items: center;
  gap: 16px;
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-left: 5px solid var(--red);
  border-radius: 14px;
  padding: 20px 24px;
  margin-bottom: 24px;
  box-shadow: var(--shadow-card);
}
.srb-title { font-family: 'Barlow Condensed', sans-serif; font-size: 20px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; color: var(--txt-head); margin: 0 0 2px; }
.srb-sub { font-size: 13px; color: var(--txt-meta); }
.srb-clear {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 9px 18px;
  background: var(--mist); border: 1px solid var(--border); border-radius: 8px;
  font-size: 13px; font-weight: 600; color: var(--txt-meta); text-decoration: none;
  transition: all .2s; white-space: nowrap;
}
.srb-clear:hover { background: rgba(220,38,38,.08); border-color: rgba(220,38,38,.4); color: var(--red); }

.empty-state { text-align: center; padding: 72px 40px; background: var(--card-bg); border: 2px dashed var(--border); border-radius: 20px; }
.empty-icon { font-size: 52px; margin-bottom: 16px; opacity: .6; }
.empty-title { font-family: 'Barlow Condensed', sans-serif; font-size: 26px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase; color: var(--txt-head); margin-bottom: 8px; }
.empty-sub { font-size: 14px; color: var(--txt-meta); margin-bottom: 24px; }
.btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 11px 24px; background: var(--red); color: #fff; border-radius: 8px; font-size: 13.5px; font-weight: 700; text-decoration: none; transition: background .2s; }
.btn-back:hover { background: var(--red-dk); }

.wk-pagination { display: flex; align-items: center; justify-content: center; gap: 6px; margin: 48px 0 0; flex-wrap: wrap; }
.wp-info { font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--txt-meta); margin-right: 6px; }
.wp-btn {
  display: inline-flex; align-items: center; justify-content: center;
  min-width: 42px; height: 42px; padding: 0 14px;
  background: var(--card-bg); border: 1.5px solid var(--border); border-radius: 8px;
  font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 600;
  color: var(--txt-body); text-decoration: none;
  transition: all .2s; white-space: nowrap;
}
.wp-btn:hover:not(.disabled) { border-color: var(--red); color: var(--red); }
.wp-btn.active { background: var(--red); border-color: var(--red); color: #fff; }
.wp-btn.disabled { opacity: .35; pointer-events: none; }
.wp-dots { height: 42px; display: flex; align-items: center; color: var(--txt-meta); font-size: 14px; padding: 0 4px; }

.img-ph { width: 100%; height: 100%; background: var(--mist); display: flex; align-items: center; justify-content: center; font-size: 28px; }

/* ── Responsive ── */
@media (max-width: 1100px) {
  .hero-zone { grid-template-columns: 55% 1fr; }
  .wk-content-row { grid-template-columns: 1fr 260px; gap: 20px; }
  .latest-grid-4 { grid-template-columns: repeat(3, 1fr); }
  .cat-more-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 900px) {
  .cat-hero-row { grid-template-columns: 1fr; }
  .cat-stack { flex-direction: row; flex-wrap: wrap; }
  .cat-stack-item { flex: 1; min-width: 200px; }
}
@media (max-width: 768px) {
  .wk-page { padding: 0 14px 60px; }
  .hero-zone { grid-template-columns: 1fr; height: auto; }
  .hero-sub { display: none; }
  .wk-content-row { grid-template-columns: 1fr; }
  .wk-sidebar { display: none; }
  .latest-grid-4 { grid-template-columns: repeat(2, 1fr); }
  .cat-more-grid { grid-template-columns: repeat(2, 1fr); }
  .cat-banner-title { font-size: 28px; }
  .cat-banner-icon { display: none; }
  .search-result-banner { grid-template-columns: 1fr; }
  .cat-hero-img { height: 200px; }
  .mini-list { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 480px) {
  .mini-list { grid-template-columns: 1fr; }
  .hero-zone { height: auto; }
  .latest-grid-4 { grid-template-columns: 1fr 1fr; gap: 12px; }
  .cat-more-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
  .cat-hero-row { grid-template-columns: 1fr; }
  .wk-sec-title { font-size: 18px; }
}
</style>

<div class="wk-page">

<?php
if ($isFiltered):
  $katInfo = null;
  if ($katFilter > 0) {
    $r = $conn->query("SELECT * FROM kategori WHERE id=$katFilter");
    $katInfo = $r ? $r->fetch_assoc() : null;
  }
  $katIcons = [
    'Politik'=>'🏛️','Teknologi'=>'💻','Olahraga'=>'⚽',
    'Kesehatan'=>'🏥','Hiburan'=>'🎬','Ekonomi'=>'📈',
    'Bisnis'=>'💼','Internasional'=>'🌏','Nasional'=>'🇮🇩',
  ];
  $catIcon = $katInfo ? ($katIcons[$katInfo['nama_kategori']] ?? '📰') : '🔍';

  $wParts = ["(COALESCE(b.status,'publish')='publish' OR b.status='')"];
  $params = []; $types = '';
  if (!empty($search)) {
    $st='%'.mysqli_real_escape_string($conn,$search).'%';
    $wParts[]="(b.judul LIKE ? OR b.isi LIKE ?)";
    $params[]=$st; $params[]=$st; $types.='ss';
  }
  if ($katFilter>0) { $wParts[]="b.kategori_id=?"; $params[]=$katFilter; $types.='i'; }
  $wSQL=implode(' AND ',$wParts);

  if ($params) {
    $cntS=$conn->prepare("SELECT COUNT(*) t FROM berita b WHERE $wSQL");
    $cntS->bind_param($types,...$params); $cntS->execute();
    $total=(int)$cntS->get_result()->fetch_assoc()['t'];
  } else {
    $total=(int)$conn->query("SELECT COUNT(*) t FROM berita b WHERE $wSQL")->fetch_assoc()['t'];
  }
  $totalPages=max(1,ceil($total/$perPage));

  $fSQL="SELECT b.*,k.nama_kategori,u.nama penulis FROM berita b
         LEFT JOIN kategori k ON b.kategori_id=k.id
         LEFT JOIN users u ON b.penulis_id=u.id
         WHERE $wSQL ORDER BY b.created_at DESC LIMIT $perPage OFFSET $offset";
  if ($params) {
    $s2=$conn->prepare($fSQL); $s2->bind_param($types,...$params); $s2->execute();
    $rows=$s2->get_result();
  } else { $rows=$conn->query($fSQL); }
  $arr=[]; while($r=$rows->fetch_assoc()) $arr[]=$r;
?>

<?php if ($katFilter > 0 && $katInfo): ?>
<div class="cat-banner">
  <div class="cat-banner-body">
    <div class="cat-banner-title">Berita <em><?= htmlspecialchars($katInfo['nama_kategori']) ?></em></div>
  </div>
  <div class="cat-banner-count"><?= number_format($total) ?> artikel</div>
</div>
<?php endif; ?>

<?php if (!empty($search)): ?>
<div class="search-result-banner">
  <div>
    <div class="srb-title">Hasil untuk "<?= htmlspecialchars($search) ?>"</div>
    <div class="srb-sub"><?= $total ?> artikel ditemukan · Halaman <?= $page ?> dari <?= $totalPages ?></div>
  </div>
  <a href="index.php" class="srb-clear">✕ Hapus pencarian</a>
</div>
<?php endif; ?>

<?php if (empty($arr)): ?>
<div class="empty-state">
  <div class="empty-icon"><?= $catIcon ?></div>
  <div class="empty-title">Tidak Ada Artikel</div>
  <div class="empty-sub">Coba gunakan kata kunci berbeda atau pilih kategori lain.</div>
  <a href="index.php" class="btn-back">← Kembali ke Beranda</a>
</div>

<?php else:
  $first = $arr[0];
  $rest  = array_slice($arr, 1, 3);
  $more  = array_slice($arr, 4);
?>

<?php if ($katFilter > 0 && $page === 1): ?>
<!-- ══ CATEGORY: Hero + Stack ══ -->
<div class="cat-hero-row">

  <a href="detail.php?id=<?= $first['id'] ?>" class="cat-hero-card">
    <div class="cat-hero-img">
      <?php if ($first['gambar']): ?>
        <img src="assets/uploads/<?= htmlspecialchars($first['gambar']) ?>" alt="">
      <?php else: ?><div class="img-ph" style="min-height:260px">📰</div><?php endif; ?>
    </div>
    <div class="cat-hero-body">
      <span class="hero-tag"><?= htmlspecialchars($first['nama_kategori']??'Berita') ?></span>
      <div class="cat-hero-title"><?= htmlspecialchars($first['judul']) ?></div>
      <div class="cat-hero-meta">
        <span>👤 <?= htmlspecialchars($first['penulis']??'') ?></span>
        <span>📅 <?= date("d M Y", strtotime($first['created_at'])) ?></span>
      </div>
    </div>
  </a>

  <?php if ($rest): ?>
  <div class="cat-stack">
    <?php foreach ($rest as $rs): ?>
    <a href="detail.php?id=<?= $rs['id'] ?>" class="cat-stack-item">
      <div class="cat-si-img">
        <?php if ($rs['gambar']): ?>
          <img src="assets/uploads/<?= htmlspecialchars($rs['gambar']) ?>" alt="">
        <?php else: ?><div class="img-ph" style="font-size:20px;min-height:110px">📰</div><?php endif; ?>
      </div>
      <div class="cat-si-body">
        <span class="cat-si-tag"><?= htmlspecialchars($rs['nama_kategori']??'') ?></span>
        <div class="cat-si-title"><?= htmlspecialchars($rs['judul']) ?></div>
        <div class="cat-si-date">📅 <?= date("d M Y", strtotime($rs['created_at'])) ?></div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

</div>

<?php if (!empty($more)): ?>
<div class="cat-sep">
  <div class="cat-sep-line"></div>
  <div class="cat-sep-label">Berita Lainnya</div>
  <div class="cat-sep-line"></div>
</div>
<div class="cat-more-grid">
  <?php foreach ($more as $ax): ?>
  <a href="detail.php?id=<?= $ax['id'] ?>" class="ltb-card">
    <div class="ltb-img">
      <?php if ($ax['gambar']): ?>
        <img loading="lazy" src="assets/uploads/<?= htmlspecialchars($ax['gambar']) ?>" alt="">
      <?php else: ?><div class="img-ph">📰</div><?php endif; ?>
      <span class="ltb-badge"><?= htmlspecialchars($ax['nama_kategori']??'') ?></span>
    </div>
    <div class="ltb-body">
      <div class="ltb-title"><?= htmlspecialchars($ax['judul']) ?></div>
      <div class="ltb-meta">
        <span>👤 <?= htmlspecialchars($ax['penulis']??'') ?></span>
        <span><?= date("d M", strtotime($ax['created_at'])) ?></span>
      </div>
    </div>
  </a>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php else: ?>
<!-- Halaman berikutnya / search: 4-col grid -->
<div class="cat-more-grid">
  <?php foreach ($arr as $ax): ?>
  <a href="detail.php?id=<?= $ax['id'] ?>" class="ltb-card">
    <div class="ltb-img">
      <?php if ($ax['gambar']): ?>
        <img loading="lazy" src="assets/uploads/<?= htmlspecialchars($ax['gambar']) ?>" alt="">
      <?php else: ?><div class="img-ph">📰</div><?php endif; ?>
      <span class="ltb-badge"><?= htmlspecialchars($ax['nama_kategori']??'') ?></span>
    </div>
    <div class="ltb-body">
      <div class="ltb-title"><?= htmlspecialchars($ax['judul']) ?></div>
      <div class="ltb-meta">
        <span>👤 <?= htmlspecialchars($ax['penulis']??'') ?></span>
        <span><?= date("d M", strtotime($ax['created_at'])) ?></span>
      </div>
    </div>
  </a>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Pagination -->
<?php if ($totalPages > 1):
  $qp=[];
  if(!empty($search)) $qp[]='search='.urlencode($search);
  if($katFilter>0)    $qp[]='kategori='.$katFilter;
  $base='index.php'.($qp?'?'.implode('&',$qp):'');
  $sep=$qp?'&':'?';
?>
<div class="wk-pagination">
  <span class="wp-info">Hal <?=$page?>/<?=$totalPages?></span>
  <?php if($page>1): ?>
    <a href="<?=$base.$sep?>page=<?=$page-1?>" class="wp-btn">‹ Prev</a>
  <?php else: ?><span class="wp-btn disabled">‹ Prev</span><?php endif; ?>
  <?php
  $range=2;
  for($p=1;$p<=$totalPages;$p++):
    if($p===1||$p===$totalPages||($p>=$page-$range&&$p<=$page+$range)):
  ?><a href="<?=$base.$sep?>page=<?=$p?>" class="wp-btn <?=$p===$page?'active':''?>"><?=$p?></a><?php
    elseif($p===$page-$range-1||$p===$page+$range+1):
  ?><span class="wp-dots">···</span><?php
    endif;
  endfor; ?>
  <?php if($page<$totalPages): ?>
    <a href="<?=$base.$sep?>page=<?=$page+1?>" class="wp-btn">Next ›</a>
  <?php else: ?><span class="wp-btn disabled">Next ›</span><?php endif; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<?php
else:
// ── NORMAL HOMEPAGE ──
$trendRes=$conn->query("
  SELECT b.*,k.nama_kategori,u.nama penulis
  FROM berita b
  LEFT JOIN kategori k ON b.kategori_id=k.id
  LEFT JOIN users u ON b.penulis_id=u.id
  WHERE (COALESCE(b.status,'publish')='publish' OR b.status='')
  ORDER BY b.created_at DESC LIMIT 4
");
$trends=[]; while($t=$trendRes->fetch_assoc()) $trends[]=$t;
$tMain  = $trends[0] ?? null;
$tSubs  = array_slice($trends, 1, 3);
$tIds   = array_column($trends, 'id');

$katRes = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$katList = []; while($k=$katRes->fetch_assoc()) $katList[]=$k;

$exSQL = implode(',', empty($tIds)?[0]:$tIds);

$kilasRes=$conn->query("
  SELECT b.*,k.nama_kategori,u.nama penulis
  FROM berita b
  LEFT JOIN kategori k ON b.kategori_id=k.id
  LEFT JOIN users u ON b.penulis_id=u.id
  WHERE (COALESCE(b.status,'publish')='publish' OR b.status='')
  AND b.id NOT IN ($exSQL)
  ORDER BY b.created_at DESC LIMIT 11
");
$kilasArr=[]; while($kw=$kilasRes->fetch_assoc()) $kilasArr[]=$kw;
$kwFeat  = $kilasArr[0] ?? null;
$kwStack = array_slice($kilasArr, 1, 10);
$kilasIds= array_column($kilasArr, 'id');

$allExclude = array_unique(array_merge($tIds, $kilasIds));
if (empty($allExclude)) $allExclude=[0];
$exSQL2 = implode(',', $allExclude);
$popularRes=$conn->query("
  SELECT b.*,k.nama_kategori,u.nama penulis,COUNT(DISTINCT c.id) jml_komentar
  FROM berita b
  LEFT JOIN kategori k ON b.kategori_id=k.id
  LEFT JOIN users u ON b.penulis_id=u.id
  LEFT JOIN komentar c ON c.berita_id=b.id
  WHERE (COALESCE(b.status,'publish')='publish' OR b.status='')
  AND b.id NOT IN ($exSQL2)
  GROUP BY b.id
  ORDER BY jml_komentar DESC, b.created_at DESC LIMIT 5
");
$popularArr=[]; while($p=$popularRes->fetch_assoc()) $popularArr[]=$p;
$popularIds = array_column($popularArr, 'id');

$allExclude2 = array_unique(array_merge($allExclude, $popularIds));
$exSQL3 = implode(',', $allExclude2);
$total3=(int)$conn->query("
  SELECT COUNT(*) t FROM berita b
  WHERE (COALESCE(b.status,'publish')='publish' OR b.status='')
  AND b.id NOT IN ($exSQL3)
")->fetch_assoc()['t'];
$totalPages3=max(1,ceil($total3/$perPage));
$latestRes=$conn->query("
  SELECT b.*,k.nama_kategori,u.nama penulis
  FROM berita b
  LEFT JOIN kategori k ON b.kategori_id=k.id
  LEFT JOIN users u ON b.penulis_id=u.id
  WHERE (COALESCE(b.status,'publish')='publish' OR b.status='')
  AND b.id NOT IN ($exSQL3)
  ORDER BY b.created_at DESC LIMIT $perPage OFFSET $offset
");
$latestArr=[]; while($l=$latestRes->fetch_assoc()) $latestArr[]=$l;
?>

<!-- ══ HERO TRENDING ══ -->
<?php if ($tMain): ?>
<div class="wk-sec-head" style="margin-top:32px">
  <span class="wk-sec-title">Berita Trending</span>
  <div class="wk-sec-divider"></div>
  <a href="index.php" class="wk-sec-link">Lihat Semua →</a>
</div>

<div class="hero-zone">
  <a href="detail.php?id=<?= $tMain['id'] ?>" class="hero-main">
    <?php if ($tMain['gambar']): ?>
      <img loading="eager" src="assets/uploads/<?= htmlspecialchars($tMain['gambar']) ?>"
           alt="<?= htmlspecialchars($tMain['judul']) ?>">
    <?php else: ?><div style="background:#1e293b;width:100%;height:100%"></div><?php endif; ?>
    <div class="hero-main-overlay"></div>
    <div class="hero-main-body">
      <span class="hero-tag"><?= htmlspecialchars($tMain['nama_kategori']??'Berita') ?></span>
      <div class="hero-main-title"><?= htmlspecialchars($tMain['judul']) ?></div>
      <div class="hero-main-meta">
        <span>👤 <?= htmlspecialchars($tMain['penulis']??'') ?></span>
        <span>📅 <?= date("d M Y", strtotime($tMain['created_at'])) ?></span>
      </div>
    </div>
  </a>
  <?php foreach ($tSubs as $ts): ?>
  <div class="hero-sub">
    <?php if ($ts['gambar']): ?>
      <img loading="lazy" src="assets/uploads/<?= htmlspecialchars($ts['gambar']) ?>" alt="">
    <?php else: ?><div style="background:#334155;width:100%;height:100%"></div><?php endif; ?>
    <div class="hero-sub-overlay">
      <span class="hero-sub-tag"><?= htmlspecialchars($ts['nama_kategori']??'') ?></span>
      <a href="detail.php?id=<?= $ts['id'] ?>" style="text-decoration:none">
        <div class="hero-sub-title"><?= htmlspecialchars($ts['judul']) ?></div>
      </a>
      <div class="hero-sub-meta">📅 <?= date("d M Y", strtotime($ts['created_at'])) ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php if (!empty($trends)): ?>
<div class="wk-ticker">
  <span class="wk-ticker-label">🔴 TERKINI</span>
  <div class="wk-ticker-track">
    <span class="wk-ticker-text">
      <?php foreach ($trends as $i => $t): ?>
        <?= ($i>0?' &nbsp;·&nbsp; ':'') . htmlspecialchars($t['judul']) ?>
      <?php endforeach; ?>
    </span>
  </div>
</div>
<?php endif; ?>
<?php endif; ?>


<!-- ══ KATEGORI STRIP ══ -->
<?php if (!empty($katList)): ?>
<div style="margin-top:32px">
  <div class="wk-sec-head" style="margin-top:0;margin-bottom:14px">
    <span class="wk-sec-title">Topik</span>
  </div>
  <div class="kat-strip">
    <a href="index.php" class="kat-pill <?= (!$katFilter&&empty($search))?'active':'' ?>">🏠 Semua</a>
    <?php foreach ($katList as $k): ?>
    <a href="index.php?kategori=<?= $k['id'] ?>" class="kat-pill <?= ($katFilter==$k['id'])?'active':'' ?>">
      <?= htmlspecialchars($k['nama_kategori']) ?>
    </a>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>


<!-- ══ KILAS WARTA + SIDEBAR ══ -->
<?php if ($kwFeat): ?>
<div class="wk-sec-head">
  <span class="wk-sec-title">Kilas Warta</span>
  <div class="wk-sec-divider"></div>
</div>

<div class="wk-content-row">
  <!-- Kolom kiri: featured + mini grid -->
  <div style="display:flex;flex-direction:column;">
    <a href="detail.php?id=<?= $kwFeat['id'] ?>" class="kwfeat">
      <div class="kwfeat-img">
        <?php if ($kwFeat['gambar']): ?>
          <img loading="lazy" src="assets/uploads/<?= htmlspecialchars($kwFeat['gambar']) ?>" alt="">
        <?php else: ?><div class="img-ph">📰</div><?php endif; ?>
        <span class="kwfeat-badge"><?= htmlspecialchars($kwFeat['nama_kategori']??'Berita') ?></span>
      </div>
      <div class="kwfeat-body">
        <div class="kwfeat-title"><?= htmlspecialchars($kwFeat['judul']) ?></div>
        <div class="kwfeat-excerpt"><?= htmlspecialchars(substr(strip_tags($kwFeat['isi']),0,180)) ?>…</div>
        <div class="kwfeat-meta">
          <span>👤 <?= htmlspecialchars($kwFeat['penulis']??'') ?></span>
          <span>📅 <?= date("d M Y", strtotime($kwFeat['created_at'])) ?></span>
        </div>
      </div>
    </a>

    <?php if (!empty($kwStack)): ?>
    <div class="mini-list">
      <?php foreach ($kwStack as $ks): ?>
      <a href="detail.php?id=<?= $ks['id'] ?>" class="mini-card">
        <div class="mini-img">
          <?php if ($ks['gambar']): ?>
            <img loading="lazy" src="assets/uploads/<?= htmlspecialchars($ks['gambar']) ?>" alt="">
          <?php else: ?><div class="img-ph" style="font-size:18px">📰</div><?php endif; ?>
        </div>
        <div class="mini-body">
          <span class="mini-cat"><?= htmlspecialchars($ks['nama_kategori']??'') ?></span>
          <div class="mini-title"><?= htmlspecialchars($ks['judul']) ?></div>
          <div class="mini-date">📅 <?= date("d M Y", strtotime($ks['created_at'])) ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Kolom kanan: sidebar sticky -->
  <aside class="wk-sidebar">
    <?php if (!empty($popularArr)): ?>
    <div class="sidebar-box">
      <div class="sidebar-box-head">🔥 Paling Banyak Dibaca</div>
      <?php foreach ($popularArr as $i => $pp): ?>
      <a href="detail.php?id=<?= $pp['id'] ?>" class="sidebar-rank-item">
        <div class="sidebar-num"><?= $i+1 ?></div>
        <div class="sidebar-rank-body">
          <div class="sidebar-rank-cat"><?= htmlspecialchars($pp['nama_kategori']??'') ?></div>
          <div class="sidebar-rank-title"><?= htmlspecialchars($pp['judul']) ?></div>
          <div class="sidebar-rank-date">📅 <?= date("d M Y", strtotime($pp['created_at'])) ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php
    $recentRes=$conn->query("
      SELECT b.*,k.nama_kategori FROM berita b
      LEFT JOIN kategori k ON b.kategori_id=k.id
      WHERE (COALESCE(b.status,'publish')='publish' OR b.status='')
      AND b.id NOT IN ($exSQL3)
      ORDER BY b.created_at DESC LIMIT 5
    ");
    $recentArr=[]; while($r=$recentRes->fetch_assoc()) $recentArr[]=$r;
    ?>
    <?php if (!empty($recentArr)): ?>
    <div class="sidebar-box">
      <div class="sidebar-box-head">🕐 Baru Saja</div>
      <?php foreach ($recentArr as $rc): ?>
      <a href="detail.php?id=<?= $rc['id'] ?>" class="sidebar-img-item">
        <div class="sidebar-img-thumb">
          <?php if ($rc['gambar']): ?>
            <img loading="lazy" src="assets/uploads/<?= htmlspecialchars($rc['gambar']) ?>" alt="">
          <?php else: ?><div class="img-ph" style="font-size:16px">📰</div><?php endif; ?>
        </div>
        <div class="sidebar-img-body">
          <div class="sidebar-img-title"><?= htmlspecialchars($rc['judul']) ?></div>
          <div class="sidebar-img-date"><?= date("d M Y", strtotime($rc['created_at'])) ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php
    $recentIds2 = array_column($recentArr, 'id');
    $allExclude3 = array_unique(array_merge($allExclude2, $recentIds2));
    $exSQL4 = implode(',', empty($allExclude3)?[0]:$allExclude3);
    $rekoRes = $conn->query("
      SELECT b.*,k.nama_kategori FROM berita b
      LEFT JOIN kategori k ON b.kategori_id=k.id
      WHERE (COALESCE(b.status,'publish')='publish' OR b.status='')
      AND b.id NOT IN ($exSQL4)
      ORDER BY b.created_at DESC LIMIT 3
    ");
    $rekoArr=[]; while($rk=$rekoRes->fetch_assoc()) $rekoArr[]=$rk;
    ?>
    <?php if (!empty($rekoArr)): ?>
    <div class="sidebar-box">
      <div class="sidebar-box-head">✨ Rekomendasi</div>
      <?php foreach ($rekoArr as $rk): ?>
      <a href="detail.php?id=<?= $rk['id'] ?>" class="sidebar-img-item">
        <div class="sidebar-img-thumb">
          <?php if ($rk['gambar']): ?>
            <img loading="lazy" src="assets/uploads/<?= htmlspecialchars($rk['gambar']) ?>" alt="">
          <?php else: ?><div class="img-ph" style="font-size:16px">📰</div><?php endif; ?>
        </div>
        <div class="sidebar-img-body">
          <div style="font-family:'Barlow Condensed',sans-serif;font-size:9px;font-weight:800;letter-spacing:.8px;text-transform:uppercase;color:var(--red);margin-bottom:2px;">
            <?= htmlspecialchars($rk['nama_kategori']??'') ?>
          </div>
          <div class="sidebar-img-title"><?= htmlspecialchars($rk['judul']) ?></div>
          <div class="sidebar-img-date"><?= date("d M Y", strtotime($rk['created_at'])) ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </aside>
</div>
<?php endif; ?>


<!-- ══ BERITA TERBARU ══ -->
<?php if (!empty($latestArr)): ?>
<div class="wk-sec-head">
  <span class="wk-sec-title">Berita Terbaru</span>
  <div class="wk-sec-divider"></div>
</div>
<div class="latest-grid-4">
  <?php foreach ($latestArr as $ax): ?>
  <a href="detail.php?id=<?= $ax['id'] ?>" class="ltb-card">
    <div class="ltb-img">
      <?php if ($ax['gambar']): ?>
        <img loading="lazy" src="assets/uploads/<?= htmlspecialchars($ax['gambar']) ?>" alt="">
      <?php else: ?><div class="img-ph">📰</div><?php endif; ?>
      <span class="ltb-badge"><?= htmlspecialchars($ax['nama_kategori']??'') ?></span>
    </div>
    <div class="ltb-body">
      <div class="ltb-title"><?= htmlspecialchars($ax['judul']) ?></div>
      <div class="ltb-meta">
        <span>👤 <?= htmlspecialchars($ax['penulis']??'') ?></span>
        <span><?= date("d M", strtotime($ax['created_at'])) ?></span>
      </div>
    </div>
  </a>
  <?php endforeach; ?>
</div>

<?php if ($totalPages3 > 1): ?>
<div class="wk-pagination">
  <span class="wp-info">Halaman <?=$page?> dari <?=$totalPages3?></span>
  <?php if ($page>1): ?>
    <a href="index.php?page=<?=$page-1?>" class="wp-btn">‹ Sebelumnya</a>
  <?php else: ?><span class="wp-btn disabled">‹ Sebelumnya</span><?php endif; ?>
  <?php
  $range=2;
  for($p=1;$p<=$totalPages3;$p++):
    if($p===1||$p===$totalPages3||($p>=$page-$range&&$p<=$page+$range)):
  ?><a href="index.php?page=<?=$p?>" class="wp-btn <?=$p===$page?'active':''?>"><?=$p?></a><?php
    elseif($p===$page-$range-1||$p===$page+$range+1):
  ?><span class="wp-dots">···</span><?php
    endif;
  endfor; ?>
  <?php if ($page<$totalPages3): ?>
    <a href="index.php?page=<?=$page+1?>" class="wp-btn">Selanjutnya ›</a>
  <?php else: ?><span class="wp-btn disabled">Selanjutnya ›</span><?php endif; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<?php endif; ?>

</div>
<?php include 'footer.php'; ?>