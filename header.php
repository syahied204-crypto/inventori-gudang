<?php require_once 'config.php'; ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Inventori Multi Cabang</title><link rel="stylesheet" href="style.css"></head><body>
<header><a href="index.php" class="logo">📦 Inventori Multi Cabang</a><nav>
<?php if (user()): ?><a href="index.php">Monitoring</a><a href="trx.php">Transaksi</a><a href="report.php">Laporan</a>
<?php if (user()['role'] === 'Admin'): ?><a href="master.php">Master Data</a><?php endif; ?><a href="logout.php">Keluar (<?= e(user()['name']) ?>)</a><?php endif; ?>
</nav></header><main>
