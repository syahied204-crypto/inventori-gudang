<?php require 'config.php'; need(); $msg = ''; $ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  chk(); $i = (int)$_POST['item']; $b = (int)$_POST['branch']; $q = (int)$_POST['qty']; $ty = $_POST['type'] === 'Keluar' ? 'Keluar' : 'Masuk'; $n = trim($_POST['note'] ?? '');
  try {
    if ($q < 1) throw new Exception('Jumlah minimal 1');
    $pdo->beginTransaction();
    $pdo->prepare('INSERT IGNORE INTO stocks(item_id,branch_id,qty) VALUES(?,?,0)')->execute([$i, $b]);
    $s = $pdo->prepare('SELECT qty FROM stocks WHERE item_id=? AND branch_id=? FOR UPDATE'); $s->execute([$i, $b]); $cur = (int)$s->fetchColumn();
    if ($ty === 'Keluar' && $cur < $q) throw new Exception("Stok tidak cukup (tersedia $cur)");
    $pdo->prepare('UPDATE stocks SET qty=qty' . ($ty === 'Masuk' ? '+' : '-') . '? WHERE item_id=? AND branch_id=?')->execute([$q, $i, $b]);
    $pdo->prepare('INSERT INTO transactions(item_id,branch_id,type,qty,note,user_id) VALUES(?,?,?,?,?,?)')->execute([$i, $b, $ty, $q, $n, user()['id']]);
    $pdo->commit(); $ok = "Transaksi $ty berhasil dicatat.";
  } catch (Exception $x) { if ($pdo->inTransaction()) $pdo->rollBack(); $msg = $x->getMessage(); }
}
$items = $pdo->query('SELECT id,code,name FROM items ORDER BY name')->fetchAll(); $br = $pdo->query('SELECT id,name FROM branches ORDER BY name')->fetchAll();
$h = $pdo->query('SELECT t.*,i.name item,b.name branch,u.name usr FROM transactions t JOIN items i ON i.id=t.item_id JOIN branches b ON b.id=t.branch_id JOIN users u ON u.id=t.user_id ORDER BY t.id DESC LIMIT 30')->fetchAll();
include 'header.php'; ?>
<h1>Transaksi barang masuk &amp; keluar</h1>
<?php if ($msg) echo '<p class="err">' . e($msg) . '</p>'; if ($ok) echo '<p class="okb">' . e($ok) . '</p>'; ?>
<form method="post" class="row"><input type="hidden" name="t" value="<?= csrf() ?>">
<label>Jenis<select name="type"><option>Masuk</option><option>Keluar</option></select></label>
<label>Cabang<select name="branch"><?php foreach ($br as $b) echo '<option value="' . $b['id'] . '">' . e($b['name']) . '</option>'; ?></select></label>
<label>Barang<select name="item"><?php foreach ($items as $x) echo '<option value="' . $x['id'] . '">' . e($x['code'] . ' - ' . $x['name']) . '</option>'; ?></select></label>
<label>Jumlah<input name="qty" type="number" min="1" value="1" required></label><label>Keterangan<input name="note" placeholder="Penerimaan / penjualan"></label><button>Catat</button></form>
<h2>Riwayat terbaru</h2><div class="scroll"><table><tr><th>#</th><th>Waktu</th><th>Jenis</th><th>Barang</th><th>Cabang</th><th>Jumlah</th><th>Ket.</th><th>Oleh</th></tr>
<?php foreach ($h as $r) echo '<tr><td>' . $r['id'] . '</td><td>' . $r['created_at'] . '</td><td>' . $r['type'] . '</td><td>' . e($r['item']) . '</td><td>' . e($r['branch']) . '</td><td>' . $r['qty'] . '</td><td>' . e($r['note']) . '</td><td>' . e($r['usr']) . '</td></tr>'; ?></table></div>
<?php include 'footer.php';
