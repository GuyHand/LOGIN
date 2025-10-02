<?php
require '../config.php';
if (!is_logged_in() || !is_admin()) redirect('../admin/admin_login.php');

$reqStmt = $pdo->query("SELECT p.*, u.name, u.email FROM pickup_requests p JOIN users u ON p.user_id=u.user_id ORDER BY p.created_at DESC");
$requests = $reqStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">
  <div class="header">
    <h2>Admin Dashboard</h2>
    <div>
      <a class="btn" href="manage_prices.php">Manage Prices</a>
      <a class="btn" href="manage_requests.php">Manage Requests</a>
      <a class="btn" href="../logout.php">Logout</a>
    </div>
  </div>

  <h3>คำขอใหม่ล่าสุด</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>ลูกค้า</th><th>ประเภท</th><th>รูป</th><th>ตำแหน่ง</th><th>ข้อความ</th><th>สถานะ</th><th>วันที่</th></tr></thead>
    <tbody>
      <?php foreach($requests as $r): ?>
        <tr>
          <td><?php echo $r['request_id']; ?></td>
          <td><?php echo htmlspecialchars($r['name'])."<br><span class='small'>".$r['email']."</span>"; ?></td>
          <td><?php echo htmlspecialchars($r['item_type']); ?></td>
          <td><?php if($r['image_path']) echo '<img src="../'.htmlspecialchars($r['image_path']).'" style="height:60px">'; ?></td>
          <td><?php echo $r['latitude'] && $r['longitude'] ? number_format($r['latitude'],6).", ".number_format($r['longitude'],6) : '-'; ?></td>
          <td><?php echo nl2br(htmlspecialchars($r['message'])); ?></td>
          <td><?php echo $r['status']; ?></td>
          <td><?php echo $r['created_at']; ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body></html>
