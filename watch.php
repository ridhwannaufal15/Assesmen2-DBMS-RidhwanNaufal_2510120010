<?php
require __DIR__ . '/db.php';
if (empty($_SESSION['uid'])) { header('Location: login.php'); exit; }
$uid = (int)$_SESSION['uid'];
$mid = (int)($_GET['id'] ?? 0);

// 1) Cek langganan aktif
$s = $db->prepare("SELECT 1 FROM subscriptions WHERE user_id=? AND expires_at>NOW() LIMIT 1");
$s->bind_param('i', $uid); $s->execute();
if ($s->get_result()->num_rows === 0) { header('Location: app.php'); exit; }

// 2) Ambil film
$s = $db->prepare("SELECT * FROM movies WHERE movie_id=?");
$s->bind_param('i', $mid); $s->execute();
$m = $s->get_result()->fetch_assoc();
if (!$m) die('Film tidak ditemukan');
if (!$m['is_available']) die('Film tidak tersedia di wilayah Anda');

// 3) Ambil progres terakhir
$s = $db->prepare("SELECT position_sec FROM watch_progress WHERE user_id=? AND movie_id=?");
$s->bind_param('ii', $uid, $mid); $s->execute();
$p = $s->get_result()->fetch_assoc();
$resume = $p ? (int)$p['position_sec'] : 0;

// 4) Simpan progres (dipanggil AJAX dari halaman player)
if (isset($_POST['pos'])) {
    $pos = (int)$_POST['pos'];
    $s = $db->prepare("INSERT INTO watch_progress (user_id,movie_id,position_sec) VALUES (?,?,?)
                       ON DUPLICATE KEY UPDATE position_sec=VALUES(position_sec)");
    $s->bind_param('iii', $uid, $mid, $pos);
    $s->execute();
    echo 'ok'; exit;
}
?>
<!DOCTYPE html><html><head><title><?= htmlspecialchars($m['judul']) ?></title>
<style>
  body{background:#000;color:#eee;font-family:sans-serif;text-align:center;padding:20px;margin:0}
  video{width:90%;max-width:900px;background:#000;border-radius:8px}
  a{color:#e50914;text-decoration:none}
  .back{text-align:left;max-width:900px;margin:0 auto 10px}
</style></head><body>

<div class="back"><a href="app.php">← Kembali ke katalog</a></div>
<h2><?= htmlspecialchars($m['judul']) ?></h2>
<!-- Poster ditambahkan di sini agar muncul sebelum video di-play -->
<video id="v" controls poster="<?= htmlspecialchars($m['poster_url']) ?>" src="<?= htmlspecialchars($m['video_url']) ?>"></video>
<p><small>Progres tontonan tersimpan otomatis.</small></p>

<script>
const v = document.getElementById('v');
const resume = <?= $resume ?>;
v.addEventListener('loadedmetadata', () => { if (resume) v.currentTime = resume; });

let last = 0;
setInterval(() => {
  const t = Math.floor(v.currentTime);
  if (!v.paused && t !== last) {
    last = t;
    fetch('watch.php?id=<?= $mid ?>', {
      method: 'POST',
      headers: {'Content-Type':'application/x-www-form-urlencoded'},
      body: 'pos=' + t
    });
  }
}, 5000);
</script>
</body></html>