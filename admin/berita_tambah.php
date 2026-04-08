<?php
include '../config/koneksi.php';

// ── Semua logika PHP HARUS di atas include header ──
if(session_status() === PHP_SESSION_NONE) session_start();

if(!isPenulis() && !isAdmin()) {
    die("Akses ditolak!");
}

$error   = '';
$success = '';

if(isset($_POST['action'])){
    $judul    = trim($_POST['judul']);
    $isi      = trim($_POST['isi']);
    $kategori = intval($_POST['kategori']);
    $penulis  = $_SESSION['user']['id'];
    $gambar   = "";
    $status   = ($_POST['action'] === 'draft') ? 'draft' : 'publish';

    if(empty($judul) || empty($isi)){
        $error = "Judul dan isi harus diisi!";
    } elseif(empty($kategori)){
        $error = "Pilih kategori!";
    } else {
        if($_FILES['gambar']['name'] != ""){
            $ext     = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];
            if(in_array($ext, $allowed)){
                if($_FILES['gambar']['size'] > 2000000){
                    $error = "Maksimal ukuran gambar 2MB";
                } else {
                    if(!is_dir("../assets/uploads")) mkdir("../assets/uploads", 0777, true);
                    $gambar = time()."_".uniqid().".".$ext;
                    if(!move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/uploads/".$gambar))
                        $error = "Gagal upload gambar!";
                }
            } else {
                $error = "Format gambar: jpg, jpeg, png, atau webp!";
            }
        }

        if(empty($error)){
            $is_trending = isset($_POST['is_trending']) ? 1 : 0;
            $stmt = $conn->prepare("INSERT INTO berita (judul,isi,gambar,kategori_id,is_trending,penulis_id,status) VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param("sssiiis", $judul, $isi, $gambar, $kategori, $is_trending, $penulis, $status);
            if($stmt->execute()){
                // ── Redirect SEBELUM ada output HTML ──
                $redirect = ($status === 'draft') ? 'dashboard.php?tab=draft' : 'dashboard.php?tab=publish';
                header("Location: $redirect");
                exit;
            } else {
                $error = "Gagal menyimpan berita!";
            }
        }
    }
}

// ── Baru include header setelah semua logika redirect selesai ──
include '../header.php';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600;700&display=swap');

:root {
  --ink:       #0d1117;
  --ink-soft:  #374151;
  --ink-muted: #6b7280;
  --ink-faint: #9ca3af;
  --paper:     #ffffff;
  --paper-2:   #f8fafc;
  --paper-3:   #f1f5f9;
  --line:      #e5e7eb;
  --blue:      #2563eb;
  --blue-lt:   #dbeafe;
  --blue-dk:   #1d4ed8;
  --amber:     #d97706;
  --amber-lt:  #fffbeb;
  --emerald:   #059669;
  --rose:      #e11d48;
  --rose-lt:   #fff1f2;
  --shadow-sm: 0 1px 3px rgba(0,0,0,.08);
  --shadow-md: 0 4px 16px rgba(0,0,0,.08);
  --r-sm: 6px; --r-md: 10px; --r-lg: 16px;
}

body.dark {
  --ink:       #f1f5f9;
  --ink-soft:  #cbd5e1;
  --ink-muted: #94a3b8;
  --ink-faint: #64748b;
  --paper:     #1a2332;
  --paper-2:   #0f1c2d;
  --paper-3:   #253549;
  --line:      #334155;
  --blue-lt:   #1e3a5f;
  --amber-lt:  #3d2a00;
  --rose-lt:   #3d0f1a;
}

.fp-wrap {
  max-width: 820px;
  margin: 0 auto;
  padding: 32px 20px 80px;
  font-family: 'DM Sans', sans-serif;
}

/* Breadcrumb */
.fp-breadcrumb {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  color: var(--ink-muted);
  margin-bottom: 24px;
}

.fp-breadcrumb a { color: var(--blue); text-decoration: none; font-weight: 500; }
.fp-breadcrumb a:hover { text-decoration: underline; }
.fp-breadcrumb .sep { color: var(--line); }

/* Header */
.fp-header { margin-bottom: 28px; }

.fp-header h1 {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 28px;
  font-weight: 800;
  color: var(--ink);
  margin: 0 0 6px;
}

.fp-header p { font-size: 14px; color: var(--ink-muted); margin: 0; }

/* Card */
.fp-card {
  background: var(--paper);
  border: 1px solid var(--line);
  border-radius: var(--r-lg);
  overflow: hidden;
  box-shadow: var(--shadow-md);
  margin-bottom: 20px;
}

.fp-card-bar {
  height: 4px;
  background: linear-gradient(90deg, #2563eb 0%, #7c3aed 50%, #ec4899 100%);
}

.fp-card-body { padding: 28px 32px; }

/* Section Label */
.fp-section {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .8px;
  color: var(--ink-muted);
  margin: 0 0 16px;
  padding-bottom: 10px;
  border-bottom: 1px solid var(--line);
}

/* Alert */
.fp-alert {
  padding: 12px 16px;
  border-radius: var(--r-md);
  margin-bottom: 20px;
  font-size: 14px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 10px;
}

.fp-alert.error {
  background: var(--rose-lt);
  border: 1px solid #fecdd3;
  color: var(--rose);
}

body.dark .fp-alert.error { background: #3d0f1a; border-color: #881337; color: #fda4af; }

/* Form Group */
.fg { margin-bottom: 20px; }

.fg label {
  display: block;
  font-size: 13px;
  font-weight: 700;
  color: var(--ink-soft);
  margin-bottom: 8px;
}

.fg .req { color: var(--rose); }

.fg input[type="text"],
.fg select,
.fg textarea {
  width: 100%;
  padding: 11px 14px;
  font-size: 14px;
  font-family: 'DM Sans', inherit;
  border: 2px solid var(--line);
  border-radius: var(--r-md);
  background: var(--paper-2);
  color: var(--ink);
  transition: all .2s;
  outline: none;
  line-height: 1.5;
  box-sizing: border-box;
}

.fg input[type="text"]:focus,
.fg select:focus,
.fg textarea:focus {
  border-color: var(--blue);
  background: var(--paper);
  box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}

body.dark .fg input,
body.dark .fg select,
body.dark .fg textarea {
  background: var(--paper-3);
  border-color: var(--line);
  color: var(--ink);
}

.fg textarea {
  resize: vertical;
  min-height: 280px;
  line-height: 1.7;
}

/* Character counter hint */
.fg-hint {
  font-size: 11px;
  color: var(--ink-faint);
  margin-top: 5px;
  display: flex;
  justify-content: space-between;
}

/* Two-col grid */
.fg-row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

/* File Drop Zone */
.file-zone {
  border: 2px dashed var(--line);
  border-radius: var(--r-md);
  padding: 28px 20px;
  text-align: center;
  cursor: pointer;
  transition: all .2s;
  background: var(--paper-2);
  position: relative;
}

.file-zone:hover, .file-zone.dragging {
  border-color: var(--blue);
  background: var(--blue-lt);
}

.file-zone input[type="file"] {
  position: absolute;
  inset: 0;
  opacity: 0;
  cursor: pointer;
  width: 100%;
  height: 100%;
}

.file-zone .fz-icon { font-size: 32px; display: block; margin-bottom: 10px; }
.file-zone .fz-text { font-size: 14px; font-weight: 600; color: var(--ink-soft); }
.file-zone .fz-hint { font-size: 12px; color: var(--ink-faint); margin-top: 4px; }

/* Image Preview */
#imgPreview {
  display: none;
  margin-top: 12px;
  border-radius: var(--r-md);
  overflow: hidden;
  max-height: 200px;
}

#imgPreview img {
  width: 100%;
  max-height: 200px;
  object-fit: cover;
  display: block;
}

/* Trending Checkbox */
.trending-box {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 16px;
  background: var(--amber-lt);
  border: 1px solid #fde68a;
  border-radius: var(--r-md);
  cursor: pointer;
  transition: all .2s;
}

.trending-box:hover { border-color: var(--amber); }

body.dark .trending-box { background: #3d2a00; border-color: #78350f; }

.trending-box input[type="checkbox"] {
  width: 18px; height: 18px;
  margin-top: 1px;
  accent-color: var(--amber);
  cursor: pointer;
  flex-shrink: 0;
}

.trending-box .tb-label {
  font-size: 13px;
  font-weight: 700;
  color: #92400e;
  display: block;
}

body.dark .trending-box .tb-label { color: #fbbf24; }

.trending-box .tb-desc {
  font-size: 12px;
  color: #b45309;
  margin-top: 2px;
  display: block;
}

body.dark .trending-box .tb-desc { color: #d97706; }

/* Divider */
.fp-divider { height: 1px; background: var(--line); margin: 4px 0 20px; }

/* Submit Area */
.fp-submit {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
}

.fp-submit-right {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.btn-cancel {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 11px 20px;
  border: 1.5px solid var(--line);
  border-radius: var(--r-md);
  background: var(--paper);
  color: var(--ink-muted);
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  transition: all .2s;
  cursor: pointer;
  font-family: inherit;
}

.btn-cancel:hover { color: var(--rose); border-color: #fecdd3; background: var(--rose-lt); }

/* Draft Button */
.btn-draft {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 11px 22px;
  background: var(--paper-2);
  border: 2px solid var(--line);
  border-radius: var(--r-md);
  color: var(--amber);
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  transition: all .2s;
  font-family: inherit;
}

.btn-draft:hover {
  background: var(--amber-lt);
  border-color: var(--amber);
  transform: translateY(-2px);
}

/* Publish Button */
.btn-publish {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 11px 26px;
  background: var(--blue);
  border: none;
  border-radius: var(--r-md);
  color: #fff;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  transition: all .2s;
  box-shadow: 0 4px 16px rgba(37,99,235,.3);
  font-family: inherit;
}

.btn-publish:hover {
  background: var(--blue-dk);
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(37,99,235,.4);
}

/* Char counter JS */
.char-counter { color: var(--ink-muted); }
.char-counter.ok   { color: var(--emerald); }
.char-counter.warn { color: var(--amber); }

@media (max-width: 600px) {
  .fp-card-body { padding: 20px 18px; }
  .fg-row2 { grid-template-columns: 1fr; }
  .fp-submit { flex-direction: column-reverse; }
  .fp-submit-right { width: 100%; }
  .btn-draft, .btn-publish { flex: 1; justify-content: center; }
}
</style>

<div class="fp-wrap">

  <!-- Breadcrumb -->
  <div class="fp-breadcrumb">
    <a href="dashboard.php">Dashboard</a>
    <span class="sep">/</span>
    <span>Buat Artikel Baru</span>
  </div>

  <!-- Header -->
  <div class="fp-header">
    <h1>✍️ Buat Artikel Baru</h1>
    <p>Tulis, simpan sebagai draft, atau langsung terbitkan ke pembaca Wartakita</p>
  </div>

  <!-- Card -->
  <div class="fp-card">
    <div class="fp-card-bar"></div>
    <div class="fp-card-body">

      <?php if($error): ?>
        <div class="fp-alert error">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" id="articleForm">

        <!-- SECTION 1: Info Dasar -->
        <p class="fp-section">📋 Informasi Dasar</p>

        <div class="fg">
          <label>Judul Artikel <span class="req">*</span></label>
          <input type="text" name="judul" id="judulInput"
            placeholder="Tulis judul yang menarik dan informatif..."
            value="<?= isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : '' ?>"
            maxlength="200" required>
          <div class="fg-hint">
            <span>Judul yang baik: jelas, informatif, dan mengundang rasa ingin tahu</span>
            <span class="char-counter" id="judulCount">0/200</span>
          </div>
        </div>

        <div class="fg-row2">
          <div class="fg">
            <label>Kategori <span class="req">*</span></label>
            <select name="kategori" required>
              <option value="">— Pilih Kategori —</option>
              <?php
              $k = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");
              while($row = $k->fetch_assoc()){
                $sel = (isset($_POST['kategori']) && $_POST['kategori'] == $row['id']) ? 'selected' : '';
                echo "<option value='{$row['id']}' $sel>" . htmlspecialchars($row['nama_kategori']) . "</option>";
              }
              ?>
            </select>
          </div>
          <div class="fg" style="display:flex;flex-direction:column;justify-content:flex-end">
            <label style="opacity:0">Trending</label>
            <label class="trending-box" for="is_trending">
              <input type="checkbox" name="is_trending" id="is_trending">
              <div>
                <span class="tb-label">🔥 Berita Trending</span>
                <span class="tb-desc">Tampil di bagian trending homepage</span>
              </div>
            </label>
          </div>
        </div>

        <div class="fp-divider"></div>

        <!-- SECTION 2: Konten -->
        <p class="fp-section">📝 Isi Artikel</p>

        <div class="fg">
          <label>Isi Berita <span class="req">*</span></label>
          <textarea name="isi" id="isiInput"
            placeholder="Tulis isi berita lengkap di sini. Gunakan paragraf yang jelas dan mudah dipahami pembaca..."
            required><?= isset($_POST['isi']) ? htmlspecialchars($_POST['isi']) : '' ?></textarea>
          <div class="fg-hint">
            <span>Tip: Mulai dengan kalimat kuat, lanjutkan dengan fakta dan detail</span>
            <span class="char-counter" id="isiCount">0 kata</span>
          </div>
        </div>

        <div class="fp-divider"></div>

        <!-- SECTION 3: Media -->
        <p class="fp-section">🖼️ Gambar Sampul</p>

        <div class="fg">
          <div class="file-zone" id="fileZone">
            <input type="file" name="gambar" id="gambarInput" accept="image/jpeg,image/png,image/webp">
            <span class="fz-icon">📁</span>
            <div class="fz-text" id="fileText">Klik atau drag & drop gambar di sini</div>
            <div class="fz-hint">Format: JPG, PNG, WebP · Maksimal 2MB</div>
          </div>
          <div id="imgPreview"><img id="previewImg" src="" alt="Preview"></div>
        </div>

        <div class="fp-divider"></div>

        <!-- SUBMIT -->
        <div class="fp-submit">
          <a href="dashboard.php" class="btn-cancel">✕ Batal</a>

          <div class="fp-submit-right">
            <button type="submit" name="action" value="draft" class="btn-draft">
              📄 Simpan sebagai Draft
            </button>
            <button type="submit" name="action" value="publish" class="btn-publish">
              🚀 Terbitkan Sekarang
            </button>
          </div>
        </div>

      </form>
    </div>
  </div>

  <!-- Info card: perbedaan draft vs publish -->
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:0">
    <div style="background:var(--paper);border:1px solid var(--line);border-radius:var(--r-md);padding:16px;border-left:3px solid var(--amber)">
      <div style="font-size:13px;font-weight:700;color:var(--amber);margin-bottom:6px">📄 Draft</div>
      <div style="font-size:12px;color:var(--ink-muted);line-height:1.5">Artikel disimpan sebagai draft dan <strong>tidak ditampilkan</strong> ke publik. Anda bisa melanjutkan mengedit kapan saja.</div>
    </div>
    <div style="background:var(--paper);border:1px solid var(--line);border-radius:var(--r-md);padding:16px;border-left:3px solid var(--blue)">
      <div style="font-size:13px;font-weight:700;color:var(--blue);margin-bottom:6px">🚀 Terbitkan</div>
      <div style="font-size:12px;color:var(--ink-muted);line-height:1.5">Artikel langsung <strong>ditampilkan ke publik</strong> di halaman utama Wartakita dan dapat dibaca semua pengunjung.</div>
    </div>
  </div>

</div>

<script>
// ── Character counter ──
const judulInput = document.getElementById('judulInput');
const isiInput   = document.getElementById('isiInput');
const judulCount = document.getElementById('judulCount');
const isiCount   = document.getElementById('isiCount');

function updateJudulCount(){
  const len = judulInput.value.length;
  judulCount.textContent = len + '/200';
  judulCount.className = 'char-counter' + (len > 180 ? ' warn' : len > 0 ? ' ok' : '');
}

function updateIsiCount(){
  const words = isiInput.value.trim().split(/\s+/).filter(w=>w).length;
  isiCount.textContent = words + ' kata';
  isiCount.className = 'char-counter' + (words >= 300 ? ' ok' : words >= 100 ? '' : '');
}

judulInput.addEventListener('input', updateJudulCount);
isiInput.addEventListener('input', updateIsiCount);
updateJudulCount(); updateIsiCount();

// ── Image Preview ──
const gambarInput = document.getElementById('gambarInput');
const imgPreview  = document.getElementById('imgPreview');
const previewImg  = document.getElementById('previewImg');
const fileText    = document.getElementById('fileText');
const fileZone    = document.getElementById('fileZone');

gambarInput.addEventListener('change', function(){
  if(this.files && this.files[0]){
    const reader = new FileReader();
    reader.onload = function(e){
      previewImg.src = e.target.result;
      imgPreview.style.display = 'block';
    };
    reader.readAsDataURL(this.files[0]);
    fileText.textContent = this.files[0].name;
  }
});

// Drag & drop
fileZone.addEventListener('dragover', e => { e.preventDefault(); fileZone.classList.add('dragging'); });
fileZone.addEventListener('dragleave', () => fileZone.classList.remove('dragging'));
fileZone.addEventListener('drop', e => {
  e.preventDefault();
  fileZone.classList.remove('dragging');
  const dt = e.dataTransfer;
  if(dt.files.length > 0){
    gambarInput.files = dt.files;
    gambarInput.dispatchEvent(new Event('change'));
  }
});

// ── Confirm before leaving with unsaved changes ──
let formChanged = false;
document.getElementById('articleForm').querySelectorAll('input,textarea,select').forEach(el => {
  el.addEventListener('change', () => formChanged = true);
  el.addEventListener('input',  () => formChanged = true);
});

window.addEventListener('beforeunload', e => {
  if(formChanged){
    e.preventDefault();
    e.returnValue = 'Perubahan belum disimpan. Yakin ingin meninggalkan halaman?';
  }
});

document.getElementById('articleForm').addEventListener('submit', () => formChanged = false);
document.querySelector('.btn-cancel').addEventListener('click', () => formChanged = false);
</script>

<?php include '../footer.php'; ?>


