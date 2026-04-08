<?php
// ══════════════════════════════════════════════════════════════
//  SEMUA logika PHP + redirect HARUS di sini, SEBELUM include
//  header.php. Kalau redirect dilakukan SETELAH header dikirim,
//  PHP lempar "headers already sent".
// ══════════════════════════════════════════════════════════════
include '../config/koneksi.php';

// Cek hak akses — redirect, jangan die()
if(!isPenulis() && !isAdmin()) {
    header("Location: ../auth/login.php");
    exit;
}

$id       = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error    = '';
$notFound = false;
$data     = null;

if($id <= 0) {
    $notFound = true;
} else {
    $stmt = $conn->prepare("SELECT * FROM berita WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if(!$data) {
        $notFound = true;
    } elseif(!isAdmin() && $data['penulis_id'] != $_SESSION['user']['id']) {
        // Bukan miliknya & bukan admin → redirect
        header("Location: dashboard.php");
        exit;
    }
}

// Proses form UPDATE
if(!$notFound && isset($_POST['update'])) {
    $judul      = trim($_POST['judul']);
    $isi        = trim($_POST['isi']);
    $kategori   = intval($_POST['kategori']);
    $gambarBaru = $data['gambar'];

    if(empty($judul) || empty($isi)) {
        $error = "Judul dan isi harus diisi!";
    } elseif(empty($kategori)) {
        $error = "Pilih kategori!";
    } else {
        // Upload gambar baru (opsional)
        if(!empty($_FILES['gambar']['name'])) {
            $ext     = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];
            if(!in_array($ext, $allowed)) {
                $error = "Format gambar harus JPG, PNG, JPEG, atau WEBP!";
            } elseif($_FILES['gambar']['size'] > 2000000) {
                $error = "Ukuran gambar maksimal 2MB";
            } else {
                // Hapus gambar lama
                if(!empty($data['gambar']) && file_exists("../assets/uploads/".$data['gambar'])) {
                    unlink("../assets/uploads/".$data['gambar']);
                }
                $gambarBaru = time()."_".uniqid().".".$ext;
                if(!move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/uploads/".$gambarBaru)) {
                    $error = "Gagal upload gambar!";
                }
            }
        }

        if(empty($error)) {
            $stmt = $conn->prepare("UPDATE berita SET judul=?,isi=?,gambar=?,kategori_id=? WHERE id=?");
            $stmt->bind_param("sssii", $judul, $isi, $gambarBaru, $kategori, $id);
            if($stmt->execute()) {
                // ✅ Redirect aman — output HTML BELUM dimulai
                header("Location: dashboard.php?msg=update_success");
                exit;
            } else {
                $error = "Gagal memperbarui berita!";
            }
        }
    }
}

// ── Baru mulai output HTML setelah semua redirect selesai ──
include '../header.php';

if($notFound) {
    echo "<p style='padding:60px;text-align:center;color:#9ca3af;font-size:16px'>⚠️ Berita tidak ditemukan.</p>";
    include '../footer.php';
    exit;
}
?>

<style>
/* ===== FORM PAGE ===== */
.form-page {
  max-width: 780px;
  margin: 32px auto 60px;
  padding: 0 20px;
}

/* ===== PAGE HEADER ===== */
.form-page-header { margin-bottom: 24px; }

.form-page-header .back-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 13px;
  font-weight: 600;
  color: #6b7280;
  text-decoration: none;
  margin-bottom: 12px;
  transition: color 0.2s;
}
.form-page-header .back-link:hover { color: #3b82f6; }

.form-page-header h1 {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 26px;
  font-weight: 800;
  color: #111827;
  margin: 0 0 4px 0;
  display: flex;
  align-items: center;
  gap: 10px;
}
body.dark .form-page-header h1 { color: #f1f5f9; }

.form-page-header p { font-size: 13px; color: #9ca3af; margin: 0; }

.article-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 11px;
  font-weight: 700;
  color: #d97706;
  background: #fffbeb;
  border: 1px solid #fde68a;
  padding: 4px 10px;
  border-radius: 20px;
  margin-top: 6px;
}
body.dark .article-badge { background: #2d1f00; border-color: #78350f; color: #fbbf24; }

/* ===== CARD ===== */
.form-card {
  background: #ffffff;
  border-radius: 16px;
  border: 1px solid #e5e7eb;
  box-shadow: 0 4px 24px rgba(0,0,0,0.06);
  overflow: hidden;
}
body.dark .form-card { background: #1a2332; border-color: #334155; box-shadow: 0 4px 24px rgba(0,0,0,0.3); }

.form-card-bar { height: 4px; background: linear-gradient(90deg, #10b981 0%, #3b82f6 50%, #8b5cf6 100%); }
.form-card-body { padding: 28px 32px 32px; }

/* ===== ALERT ===== */
.alert {
  padding: 12px 16px;
  border-radius: 10px;
  margin-bottom: 20px;
  font-size: 14px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 8px;
}
.alert-error  { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }
body.dark .alert-error { background: #3d1a1a; border-color: #7f1d1d; color: #fca5a5; }

/* ===== FORM ELEMENTS ===== */
.form-section-label {
  font-size: 11px; font-weight: 700; text-transform: uppercase;
  letter-spacing: 0.8px; color: #9ca3af; margin-bottom: 14px; margin-top: 4px;
}
body.dark .form-section-label { color: #475569; }

.form-divider { height: 1px; background: #f1f5f9; margin: 6px 0 20px; }
body.dark .form-divider { background: #253549; }

.form-group { margin-bottom: 18px; }
.form-group label {
  display: flex; align-items: center; gap: 6px;
  font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 7px;
}
body.dark .form-group label { color: #e2e8f0; }

.form-group input[type="text"],
.form-group select,
.form-group textarea {
  width: 100%; padding: 11px 14px; font-size: 14px; font-family: inherit;
  border: 2px solid #e5e7eb; border-radius: 10px; background: #f9fafb;
  color: #111827; transition: all 0.2s ease; outline: none;
}
body.dark .form-group input[type="text"],
body.dark .form-group select,
body.dark .form-group textarea { background: #0f1c2d; border-color: #334155; color: #f1f5f9; }
body.dark .form-group input[type="text"]::placeholder,
body.dark .form-group textarea::placeholder { color: #475569; }

.form-group input[type="text"]:focus,
.form-group select:focus,
.form-group textarea:focus {
  border-color: #3b82f6; background: #ffffff;
  box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
}
body.dark .form-group input[type="text"]:focus,
body.dark .form-group select:focus,
body.dark .form-group textarea:focus { background: #0a1628; box-shadow: 0 0 0 3px rgba(59,130,246,0.2); }

.form-group textarea { resize: vertical; min-height: 240px; line-height: 1.7; }
.form-group select option { background: #ffffff; color: #111827; }
body.dark .form-group select option { background: #1a2332; color: #f1f5f9; }

/* ===== IMAGE PREVIEW ===== */
.image-preview-box {
  margin-bottom: 12px; border-radius: 10px; overflow: hidden;
  border: 2px solid #e5e7eb; position: relative;
}
body.dark .image-preview-box { border-color: #334155; }
.image-preview-box img { width: 100%; max-height: 220px; object-fit: cover; display: block; }
.image-preview-label {
  position: absolute; top: 10px; left: 10px;
  background: rgba(0,0,0,0.55); color: white; font-size: 11px; font-weight: 700;
  padding: 3px 10px; border-radius: 20px; backdrop-filter: blur(4px);
}

/* ===== FILE INPUT ===== */
.file-input-label {
  display: flex; align-items: center; gap: 10px; padding: 11px 14px;
  border: 2px dashed #d1d5db; border-radius: 10px; background: #f9fafb;
  cursor: pointer; transition: all 0.2s; font-size: 13px; color: #6b7280;
}
.file-input-label:hover { border-color: #3b82f6; background: #eff6ff; color: #3b82f6; }
body.dark .file-input-label { background: #0f1c2d; border-color: #334155; color: #64748b; }
body.dark .file-input-label:hover { border-color: #3b82f6; background: #1e3a5f; color: #93c5fd; }
.file-input-label input[type="file"] { display: none; }
.file-hint { font-size: 11px; color: #9ca3af; margin-top: 5px; display: block; }
body.dark .file-hint { color: #475569; }

/* ===== FORM ACTIONS ===== */
.form-submit-area {
  display: flex; align-items: center; justify-content: space-between;
  gap: 12px; flex-wrap: wrap;
}
.btn-submit-update {
  display: inline-flex; align-items: center; gap: 8px;
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  color: white; padding: 12px 28px; border-radius: 10px;
  font-size: 14px; font-weight: 700; border: none; cursor: pointer;
  transition: all 0.2s ease; box-shadow: 0 4px 14px rgba(16,185,129,0.3);
  font-family: inherit;
}
.btn-submit-update:hover {
  background: linear-gradient(135deg, #059669 0%, #047857 100%);
  transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,0.4);
}
.btn-cancel {
  display: inline-flex; align-items: center; gap: 6px;
  color: #6b7280; font-size: 13px; font-weight: 600; text-decoration: none;
  padding: 10px 18px; border-radius: 10px; border: 1px solid #e5e7eb;
  background: #f9fafb; transition: all 0.2s;
}
.btn-cancel:hover { color: #ef4444; border-color: #fecaca; background: #fff5f5; }
body.dark .btn-cancel { background: #253549; border-color: #334155; color: #94a3b8; }
body.dark .btn-cancel:hover { color: #fca5a5; border-color: #7f1d1d; background: #3d1a1a; }

@media (max-width: 600px) {
  .form-card-body { padding: 20px 18px 24px; }
  .form-submit-area { flex-direction: column-reverse; align-items: stretch; }
  .btn-submit-update, .btn-cancel { justify-content: center; }
}
</style>

<div class="form-page">

  <div class="form-page-header">
    <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>
    <h1>✏️ Edit Artikel</h1>
    <p>Perbarui konten artikel yang sudah diterbitkan</p>
    <span class="article-badge">📄 ID #<?= $id ?> · <?= htmlspecialchars(mb_strimwidth($data['judul'], 0, 50, '...')) ?></span>
  </div>

  <div class="form-card">
    <div class="form-card-bar"></div>
    <div class="form-card-body">

      <?php if($error): ?>
        <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data">

        <p class="form-section-label">📋 Informasi Dasar</p>

        <div class="form-group">
          <label for="judul">Judul Berita <span style="color:#ef4444;">*</span></label>
          <input type="text" id="judul" name="judul"
            value="<?= htmlspecialchars($data['judul']) ?>"
            placeholder="Judul artikel..." required>
        </div>

        <div class="form-group">
          <label for="kategori">Kategori <span style="color:#ef4444;">*</span></label>
          <select id="kategori" name="kategori" required>
            <option value="">— Pilih Kategori —</option>
            <?php
            $k = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");
            while($row = $k->fetch_assoc()){
              $sel = ($row['id'] == $data['kategori_id']) ? 'selected' : '';
              echo "<option value='{$row['id']}' $sel>" . htmlspecialchars($row['nama_kategori']) . "</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-divider"></div>

        <p class="form-section-label">📝 Konten Artikel</p>

        <div class="form-group">
          <label for="isi">Isi Berita <span style="color:#ef4444;">*</span></label>
          <textarea id="isi" name="isi" rows="14" required><?= htmlspecialchars($data['isi']) ?></textarea>
        </div>

        <div class="form-divider"></div>

        <p class="form-section-label">🖼️ Gambar Sampul</p>

        <?php if(!empty($data['gambar'])): ?>
          <div class="image-preview-box">
            <span class="image-preview-label">📌 Gambar Saat Ini</span>
            <img src="../assets/uploads/<?= htmlspecialchars($data['gambar']) ?>" alt="Gambar artikel">
          </div>
        <?php endif; ?>

        <div class="form-group">
          <label>Ganti Gambar <span style="color:#9ca3af;font-weight:400;">(opsional)</span></label>
          <label class="file-input-label">
            <span style="font-size:18px;">📁</span>
            <span id="fileName">
              <?= !empty($data['gambar']) ? 'Klik untuk ganti gambar...' : 'Klik untuk pilih gambar...' ?>
            </span>
            <input type="file" name="gambar" id="gambar" accept="image/*"
              onchange="document.getElementById('fileName').textContent = this.files[0]?.name || 'Klik untuk pilih gambar...'">
          </label>
          <span class="file-hint">Format: JPG, PNG, WebP · Maksimal 2MB · Gambar lama akan otomatis diganti</span>
        </div>

        <div class="form-divider"></div>

        <div class="form-submit-area">
          <a href="dashboard.php" class="btn-cancel">✕ Batal</a>
          <button type="submit" name="update" class="btn-submit-update">
            ✅ Simpan Perubahan
          </button>
        </div>

      </form>
    </div>
  </div>

</div>

<?php include '../footer.php'; ?>