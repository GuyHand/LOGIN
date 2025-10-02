<?php
require '../config.php';
if (!is_logged_in() || !is_admin()) redirect('admin_login.php');

$action = $_POST['action'] ?? null;
if ($action === 'add') {
    $t = trim($_POST['item_type']); $p = floatval($_POST['price']);
    if ($t) {
        $ins = $pdo->prepare("INSERT INTO prices (item_type, price_per_kg) VALUES (?, ?) ON DUPLICATE KEY UPDATE price_per_kg = VALUES(price_per_kg)");
        $ins->execute([$t,$p]);
    }
    redirect('manage_prices.php');
} elseif ($action === 'delete') {
    $id = intval($_POST['id']);
    $pdo->prepare("DELETE FROM prices WHERE price_id = ?")->execute([$id]);
    redirect('manage_prices.php');
}
$prices = $pdo->query("SELECT * FROM prices ORDER BY item_type")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Manage Prices</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">
  <a href="dashboard.php" class="small">← กลับ</a>
  <h2>Manage Prices</h2>
  <form method="post" style="display:flex; gap:8px; align-items:center;">
    <input class="input" name="item_type" placeholder="ประเภท (เช่น เหล็ก)" required style="width:40%">
    <input class="input" name="price" placeholder="ราคา (บาท/กก.)" required style="width:25%">
    <input type="hidden" name="action" value="add">
    <button class="btn" type="submit">เพิ่ม/อัปเดต</button>
  </form>

  <h3>รายการราคา</h3>
  <table class="table">
    <thead><tr><th>ประเภท</th><th>ราคา</th><th>ลบ</th></tr></thead>
    <tbody>
      <?php foreach($prices as $p): ?>
        <tr>
          <td><?php echo htmlspecialchars($p['item_type']); ?></td>
          <td><?php echo number_format($p['price_per_kg'],2); ?></td>
          <td>
            <form method="post" style="display:inline">
              <input type="hidden" name="id" value="<?php echo $p['price_id']; ?>">
              <input type="hidden" name="action" value="delete">
              <button class="btn" type="submit" style="background:#d9534f">ลบ</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body></html>
