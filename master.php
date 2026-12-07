<?php require 'config.php'; need('Admin'); $msg = '';
$T = ['branches' => ['Cabang', ['name' => ['Nama'], 'address' => ['Alamat']]],
  'categories' => ['Kategori', ['name' => ['Nama']]],
  'suppliers' => ['Supplier', ['name' => ['Nama'], 'phone' => ['Telepon']]],
  'items' => ['Barang', ['code' => ['Kode'], 'name' => ['Nama'], 'category_id' => ['Kategori', 'categories'], 'supplier_id' => ['Supplier', 'suppliers'], 'unit' => ['Satuan'], 'min_stock' => ['Stok minimum', 'number']]]];
$t = $_GET['t'] ?? 'items'; if (!isset($T[$t])) $t = 'items'; [$title, $F] = $T[$t];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  chk(); $a = $_POST['act'] ?? ''; $id = (int)($_POST['id'] ?? 0); $v = [];
  foreach ($F as $col => $d) $v[] = trim($_POST[$col] ?? '');
  $cols = array_keys($F);
  try {
    if ($a === 'add' && $v[0] !== '') $pdo->prepare("INSERT INTO $t(" . implode(',', $cols) . ') VALUES(' . implode(',', array_fill(0, count($cols), '?')) . ')')->execute($v);
    if ($a === 'save') $pdo->prepare("UPDATE $t SET " . implode('=?,', $cols) . '=? WHERE id=?')->execute([...$v, $id]);
    if ($a === 'del') $pdo->prepare("DELETE FROM $t WHERE id=?")->execute([$id]);
  } catch (PDOException $x) { $msg = 'Gagal: data masih dipakai di data lain atau isian tidak valid (kode barang harus unik).'; }
}
function fld($c, $d, $val, $T) { global $pdo; $l = e($d[0]); $x = $d[1] ?? '';
  if (isset($T[$x])) { $o = ''; foreach ($pdo->query("SELECT id,name FROM $x ORDER BY name") as $r) $o .= '<option value="' . $r['id'] . '"' . ($r['id'] == $val ? ' selected' : '') . '>' . e($r['name']) . '</option>'; return "<label>$l<select name=\"$c\">$o</select></label>"; }
  return "<label>$l<input name=\"$c\" " . ($x === 'number' ? 'type="number" min="0"' : '') . ' value="' . e($val) . '" required></label>'; }
$rows = $pdo->query("SELECT * FROM $t ORDER BY id")->fetchAll();
include 'header.php'; ?>
<h1>Master data</h1><p class="tabs"><?php foreach ($T as $k => $d) echo '<a href="?t=' . $k . '"' . ($k === $t ? ' class="on"' : '') . '>' . $d[0] . '</a>'; ?></p>
<?php if ($msg) echo '<p class="err">' . e($msg) . '</p>'; ?>
<h2>Tambah <?= e($title) ?></h2><form method="post" class="row"><input type="hidden" name="t" value="<?= csrf() ?>">
<?php foreach ($F as $c => $d) echo fld($c, $d, '', $T); ?><button name="act" value="add">Tambah</button></form>
<h2>Daftar <?= e($title) ?> (<?= count($rows) ?>)</h2>
<?php foreach ($rows as $r): ?><form method="post" class="row"><input type="hidden" name="t" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>">
<?php foreach ($F as $c => $d) echo fld($c, $d, $r[$c], $T); ?><button name="act" value="save">Simpan</button>
<button name="act" value="del" class="del" onclick="return confirm('Hapus data ini?')">Hapus</button></form><?php endforeach; include 'footer.php';
