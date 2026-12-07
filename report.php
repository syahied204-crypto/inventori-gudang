<?php require 'config.php'; need();
$br = $pdo->query('SELECT id,name FROM branches ORDER BY name')->fetchAll(); $b = (int)($_GET['b'] ?? 0); $bn = '';
if ($b) { // laporan per cabang: masuk, keluar, stok akhir
  foreach ($br as $x) if ($x['id'] == $b) $bn = $x['name'];
  $s = $pdo->prepare("SELECT i.code,i.name,i.unit,
    COALESCE((SELECT SUM(qty) FROM transactions WHERE item_id=i.id AND branch_id=? AND type='Masuk'),0) masuk,
    COALESCE((SELECT SUM(qty) FROM transactions WHERE item_id=i.id AND branch_id=? AND type='Keluar'),0) keluar,
    COALESCE((SELECT qty FROM stocks WHERE item_id=i.id AND branch_id=?),0) stok FROM items i ORDER BY i.name");
  $s->execute([$b, $b, $b]); $head = ['Kode', 'Barang', 'Satuan', 'Masuk', 'Keluar', 'Stok akhir']; $rows = array_map('array_values', $s->fetchAll()); $title = "Laporan cabang $bn";
} else { // konsolidasi: stok tiap cabang + total
  $st = []; foreach ($pdo->query('SELECT item_id,branch_id,qty FROM stocks') as $r) $st[$r['item_id']][$r['branch_id']] = $r['qty'];
  $head = array_merge(['Kode', 'Barang', 'Satuan'], array_column($br, 'name'), ['Total']); $rows = [];
  foreach ($pdo->query('SELECT id,code,name,unit FROM items ORDER BY name') as $i) { $r = [$i['code'], $i['name'], $i['unit']]; $t = 0;
    foreach ($br as $x) { $q = (int)($st[$i['id']][$x['id']] ?? 0); $r[] = $q; $t += $q; } $rows[] = array_merge($r, [$t]); }
  $title = 'Laporan konsolidasi semua cabang';
}
if (isset($_GET['csv'])) { header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename="laporan.csv"');
  $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF"); fputcsv($o, $head, ';'); foreach ($rows as $r) fputcsv($o, $r, ';'); exit; }
include 'header.php'; ?>
<h1><?= e($title) ?></h1>
<form class="filter"><select name="b"><option value="0">Konsolidasi (semua cabang)</option><?php foreach ($br as $x) echo '<option value="' . $x['id'] . '"' . ($x['id'] == $b ? ' selected' : '') . '>' . e($x['name']) . '</option>'; ?></select>
<button>Tampilkan</button><a class="btn" href="?b=<?= $b ?>&csv=1">Unduh CSV</a></form>
<div class="scroll"><table><tr><?php foreach ($head as $h) echo '<th>' . e($h) . '</th>'; ?></tr>
<?php foreach ($rows as $r) { echo '<tr>'; foreach ($r as $v) echo '<td>' . e($v) . '</td>'; echo '</tr>'; } ?></table></div>
<?php include 'footer.php';