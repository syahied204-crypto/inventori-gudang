<?php require 'config.php'; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  chk(); $s = $pdo->prepare('SELECT * FROM users WHERE email=?'); $s->execute([trim($_POST['email'] ?? '')]); $u = $s->fetch();
  if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
    session_regenerate_id(true); $_SESSION['u'] = ['id' => $u['id'], 'name' => $u['name'], 'role' => $u['role']]; header('Location: index.php'); exit;
  } $msg = 'Email atau sandi salah.';
}
include 'header.php'; ?>
<?php if ($msg) echo '<p class="err">' . e($msg) . '</p>'; ?>
<form method="post" class="auth"><h2>Masuk</h2><input type="hidden" name="t" value="<?= csrf() ?>">
<input name="email" type="email" placeholder="Email" required><input name="password" type="password" placeholder="Sandi" required><button>Masuk</button></form>
<?php include 'footer.php';
