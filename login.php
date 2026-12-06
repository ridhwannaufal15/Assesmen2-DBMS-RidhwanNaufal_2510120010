<?php
require 'db.php';
$err = '';

// Proses login
if (isset($_POST['login'])) {
    $s = $db->prepare("SELECT * FROM users WHERE email=?");
    $s->bind_param('s', $_POST['email']);
    $s->execute();
    $u = $s->get_result()->fetch_assoc();
    if ($u && password_verify($_POST['password'], $u['password'])) {
        $_SESSION['uid']  = $u['user_id'];
        $_SESSION['nama'] = $u['nama'];
        header('Location: app.php'); exit;
    }
    $err = 'Email atau password salah';
}

// Proses daftar
if (isset($_POST['register'])) {
    $h = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $s = $db->prepare("INSERT INTO users (email,password,nama) VALUES (?,?,?)");
    $s->bind_param('sss', $_POST['email'], $h, $_POST['nama']);
    if ($s->execute()) {
        $err = 'Berhasil daftar, silakan login';
    } else {
        $err = 'Email sudah dipakai';
    }
}
?>
<!DOCTYPE html><html><head><title>Login</title>
<style>
  body{font-family:sans-serif;background:#111;color:#eee;display:flex;justify-content:center;padding-top:60px;margin:0}
  .box{background:#1c1c24;padding:24px;border-radius:8px;width:300px}
  input{width:100%;padding:6px;margin:6px 0;background:#000;color:#fff;border:1px solid #333;box-sizing:border-box}
  button{width:100%;padding:8px;background:#e50914;color:#fff;border:0;border-radius:4px;cursor:pointer;font-weight:bold}
  h2{margin-top:0}
  hr{border-color:#333;margin:18px 0}
  .err{color:#ff6b6b;font-size:13px}
</style></head><body>
<div class="box">
  <h2>🎬 Streaming Movie</h2>
  <?php if ($err): ?><p class="err"><?= htmlspecialchars($err) ?></p><?php endif; ?>

  <form method="post">
    <input name="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>
    <button name="login">LOGIN</button>
  </form>
  <hr>
  <form method="post">
    <input name="nama" placeholder="Nama" required>
    <input name="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>
    <button name="register">DAFTAR</button>
  </form>
</div></body></html>