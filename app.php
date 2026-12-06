<?php
require __DIR__ . '/db.php';
if (empty($_SESSION['uid'])) { header('Location: login.php'); exit; }
$uid = (int)$_SESSION['uid'];

// Aktivasi langganan 30 hari
if (isset($_POST['subscribe'])) {
    $exp = date('Y-m-d H:i:s', strtotime('+30 days'));
    $s = $db->prepare("INSERT INTO subscriptions (user_id,plan_name,expires_at) VALUES (?,'Premium',?)");
    $s->bind_param('is', $uid, $exp);
    $s->execute();
    header('Location: app.php'); exit;
}

// Cek langganan aktif
$s = $db->prepare("SELECT 1 FROM subscriptions WHERE user_id=? AND expires_at>NOW() LIMIT 1");
$s->bind_param('i', $uid); $s->execute();
$aktif = $s->get_result()->num_rows > 0;

$movies = $db->query("SELECT * FROM movies ORDER BY movie_id");
?>
<!DOCTYPE html><html><head><title>Beranda</title>
<style>
  body{font-family:sans-serif;background:#111;color:#eee;margin:0}
  header{display:flex;justify-content:space-between;padding:12px 20px;background:#1c1c24;align-items:center}
  header a{color:#e50914;text-decoration:none}
  .banner{background:#5a3a00;padding:10px 20px;display:flex;justify-content:space-between;align-items:center}
  .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;padding:20px}
  .card{background:#1c1c24;padding:12px;border-radius:8px;display:flex;flex-direction:column}
  .card img{width:100%;height:300px;object-fit:cover;border-radius:6px;margin-bottom:10px}
  .card h3{margin:0 0 6px 0;font-size:16px}
  .card p{margin:0 0 12px 0;font-size:13px;color:#aaa;flex-grow:1}
  .card a{color:#e50914;text-decoration:none;font-weight:bold;text-align:center;padding:8px;background:#000;border-radius:4px}
  button{background:#e50914;color:#fff;border:0;padding:8px 16px;border-radius:4px;cursor:pointer;font-weight:bold}
</style></head><body>

<header>
  <strong>🎬 Streaming Movie</strong>
  <span>Hai, <?= htmlspecialchars($_SESSION['nama']) ?> | <a href="logout.php">Logout</a></span>
</header>

<?php if (!$aktif): ?>
  <div class="banner">
    <span>⚠ Langganan belum aktif — kamu belum bisa menonton</span>
    <form method="post"><button name="subscribe">Aktifkan 30 hari</button></form>
  </div>
<?php endif; ?>

<div class="grid">
<?php while ($m = $movies->fetch_assoc()): ?>
  <div class="card">
    <img src="<?= htmlspecialchars($m['poster_url']) ?>" alt="Poster <?= htmlspecialchars($m['judul']) ?>">
    <h3><?= htmlspecialchars($m['judul']) ?></h3>
    <p><?= htmlspecialchars($m['genre']) ?></p>
    <a href="watch.php?id=<?= (int)$m['movie_id'] ?>">▶ Tonton</a>
  </div>
<?php endwhile; ?>
</div>
</body></html>