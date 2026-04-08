<?php
// ═══════════════════════════════════════════════
// toast.php — include ini di dalam header.php
// Letakkan: <?php include 'toast.php'; ?> di header
// ═══════════════════════════════════════════════
if(isset($_SESSION['toast'])):
    $toast = $_SESSION['toast'];
    unset($_SESSION['toast']); // Hapus setelah ditampilkan
?>

<style>
/* ─── Toast WartaKita ─── */
.wk-toast-wrap {
  position: fixed;
  top: 24px;
  right: 24px;
  z-index: 99999;
  pointer-events: none;
}

.wk-toast {
  pointer-events: all;
  display: flex;
  align-items: flex-start;
  gap: 14px;
  background: #fff;
  border-radius: 16px;
  padding: 18px 20px 18px 18px;
  min-width: 300px;
  max-width: 360px;
  box-shadow:
    0 0 0 1px rgba(0,0,0,0.06),
    0 8px 32px rgba(0,0,0,0.14),
    0 2px 8px rgba(0,0,0,0.08);
  animation: toastIn .45s cubic-bezier(.34,1.56,.64,1) both;
  position: relative;
  overflow: hidden;
}

/* Garis bawah progress */
.wk-toast::after {
  content: '';
  position: absolute;
  bottom: 0; left: 0;
  height: 3px;
  width: 100%;
  background: linear-gradient(90deg, #c0392b, #e05c4e);
  border-radius: 0 0 16px 16px;
  animation: toastProgress 4s linear forwards;
  transform-origin: left;
}

@keyframes toastIn {
  from { opacity: 0; transform: translateX(120%) scale(0.9); }
  to   { opacity: 1; transform: translateX(0) scale(1); }
}

@keyframes toastOut {
  from { opacity: 1; transform: translateX(0) scale(1); max-height: 200px; margin-bottom: 0; }
  to   { opacity: 0; transform: translateX(120%) scale(0.9); max-height: 0; margin-bottom: -20px; }
}

@keyframes toastProgress {
  from { transform: scaleX(1); }
  to   { transform: scaleX(0); }
}

/* Icon bulat */
.wk-toast-ico {
  width: 42px; height: 42px; flex-shrink: 0;
  border-radius: 50%;
  background: linear-gradient(135deg, #fde8e6, #fcd0cc);
  border: 2px solid rgba(192,57,43,0.15);
  display: flex; align-items: center; justify-content: center;
  font-size: 18px;
}

/* Konten teks */
.wk-toast-body { flex: 1; min-width: 0; }

.wk-toast-label {
  font-size: 10.5px; font-weight: 700;
  letter-spacing: 1.8px; text-transform: uppercase;
  color: #c0392b;
  margin-bottom: 3px;
  font-family: 'Source Sans 3', sans-serif;
}

.wk-toast-msg {
  font-size: 14px; font-weight: 400;
  color: #333; line-height: 1.5;
  font-family: 'Source Sans 3', sans-serif;
}

.wk-toast-time {
  font-size: 11.5px; color: #aaa;
  margin-top: 4px;
  font-family: 'Source Sans 3', sans-serif;
}

/* Tombol tutup */
.wk-toast-close {
  position: absolute; top: 12px; right: 12px;
  width: 22px; height: 22px;
  border: none; background: transparent; cursor: pointer;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: #bbb; font-size: 14px; line-height: 1;
  transition: background .15s, color .15s;
  padding: 0;
}
.wk-toast-close:hover { background: rgba(0,0,0,0.07); color: #555; }

/* Dark mode */
body.dark .wk-toast {
  background: #2a2420;
  box-shadow: 0 0 0 1px rgba(255,255,255,0.07), 0 8px 32px rgba(0,0,0,0.5);
}
body.dark .wk-toast-msg { color: #e8e0d8; }
body.dark .wk-toast-time { color: #666; }
body.dark .wk-toast-close { color: #555; }
body.dark .wk-toast-close:hover { background: rgba(255,255,255,0.08); color: #999; }
body.dark .wk-toast-ico {
  background: linear-gradient(135deg, #3a1a14, #4a2018);
  border-color: rgba(192,57,43,0.25);
}

@media (max-width: 480px) {
  .wk-toast-wrap { top: 12px; right: 12px; left: 12px; }
  .wk-toast { min-width: unset; max-width: unset; width: 100%; }
}
</style>

<div class="wk-toast-wrap" id="wkToastWrap">
  <div class="wk-toast" id="wkToast">

    <!-- Icon -->
    <div class="wk-toast-ico">👋</div>

    <!-- Body -->
    <div class="wk-toast-body">
      <p class="wk-toast-label">Berhasil Keluar</p>
      <p class="wk-toast-msg"><?= htmlspecialchars($toast['pesan']) ?></p>
      <p class="wk-toast-time" id="wkToastTime">Baru saja</p>
    </div>

    <!-- Tombol tutup -->
    <button class="wk-toast-close" onclick="wkDismissToast()" aria-label="Tutup">✕</button>

  </div>
</div>

<script>
(function(){
  var wrap = document.getElementById('wkToastWrap');
  var toast = document.getElementById('wkToast');
  var timeEl = document.getElementById('wkToastTime');
  var start = Date.now();

  // Update waktu relatif
  var timer = setInterval(function(){
    var s = Math.floor((Date.now() - start) / 1000);
    timeEl.textContent = s < 5 ? 'Baru saja' : s + ' detik yang lalu';
  }, 1000);

  // Auto dismiss setelah 4.5 detik
  var autoDismiss = setTimeout(function(){ wkDismissToast(); }, 4500);

  window.wkDismissToast = function(){
    clearTimeout(autoDismiss);
    clearInterval(timer);
    toast.style.animation = 'toastOut .35s cubic-bezier(.55,.055,.675,.19) forwards';
    setTimeout(function(){ if(wrap) wrap.remove(); }, 380);
  };
})();
</script>

<?php endif; ?> 