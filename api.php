<?php require 'config.php'; need(); header('Content-Type: application/json');
$b = (int)($_GET['b'] ?? 0);
$s = $pdo->prepare('SELECT i.id,i.code,i.name,i.unit,i.min_stock,b.name branch,COALESCE(s.qty,0) qty FROM items i CROSS JOIN branches b
  LEFT JOIN stocks s ON s.item_id=i.id AND s.branch_id=b.id' . ($b ? ' WHERE b.id=?' : '') . ' ORDER BY i.name,b.name');
$s->execute($b ? [$b] : []); echo json_encode($s->fetchAll());
