<?php require 'config.php'; need();
$c = fn($t) => (int)$pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn();
$tot = (int)$pdo->query('SELECT COALESCE(SUM(qty),0) FROM stocks')->fetchColumn();
$br = $pdo->query('SELECT id,name FROM branches ORDER BY name')->fetchAll();
include 'header.php'; ?>
<h1>Monitoring stok real-time</h1>
<div class="cards"><div><b><?= $c('items') ?></b>Jenis barang</div><div><b><?= $c('branches') ?></b>Cabang</div><div><b><?= $tot ?></b>Total unit</div><div class="lowcard"><b id="lowc">0</b>Stok menipis</div></div>
<p id="warn" class="err" style="display:none">⚠ Ada barang dengan stok di bawah atau sama dengan stok minimum (baris merah).</p>
<form class="filter"><select id="br"><option value="0">Semua cabang</option><?php foreach ($br as $b) echo '<option value="' . $b['id'] . '">' . e($b['name']) . '</option>'; ?></select><small>Diperbarui otomatis tiap 5 detik</small></form>
<div class="scroll"><table><tr><th>Kode</th><th>Barang</th><th>Cabang</th><th>Stok</th><th>Minimum</th><th>Status</th></tr><tbody id="rows"></tbody></table></div>
<?php include 'footer.php';
