<?php
require '../config.php';
if (!is_logged_in() || is_admin()) redirect('../login.php');

$stmt = $pdo->query("SELECT * FROM prices ORDER BY item_type ASC");
$prices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Prices</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">
  <a href="dashboard.php" class="small">← กลับ</a>
  <h2>เรทราคา</h2>
  <?php if(empty($prices)): ?>
    <div class="card">ยังไม่มีการตั้งราคา</div>
  <?php else: ?>
    <table class="table">
      <thead><tr><th>ประเภท</th><th>ราคา (บาท/กก.)</th></tr></thead>
      <tbody>
        <?php foreach($prices as $p): ?>
          <tr><td><?php echo htmlspecialchars($p['item_type']); ?></td><td><?php echo number_format($p['price_per_kg'],2); ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
</body></html>
