<?php
require '../config.php';
if (!is_logged_in() || is_admin()) redirect('../login.php');

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM pickup_requests WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dashboard</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">
  <div class="header">
    <h2>สวัสดี, <?php echo htmlspecialchars($_SESSION['name']); ?></h2>
    <div>
      <a class="btn" href="request_pickup.php">Request Pickup</a>
      <a class="btn" href="prices.php">ดูเรทราคา</a>
      <a class="btn" href="../logout.php">Logout</a>
    </div>
  </div>

  <h3>ประวัติคำขอรับของ</h3>
  <?php if(empty($requests)): ?>
    <div class="card">ยังไม่มีคำขอ</div>
  <?php else: ?>
    <table class="table">
      <thead><tr><th>ID</th><th>ประเภท</th><th>รูป</th><th>สถานะ</th><th>วันที่</th><th>การกระทำ</th></tr></thead>
      <tbody>
        <?php foreach($requests as $r): ?>
          <tr>
            <td><?php echo $r['request_id']; ?></td>
            <td><?php echo htmlspecialchars($r['item_type']); ?></td>
            <td><?php if($r['image_path']) echo '<img src="../'.htmlspecialchars($r['image_path']).'" style="height:60px">'; ?></td>
            <td><?php echo $r['status']; ?></td>
            <td><?php echo $r['created_at']; ?></td>
            <td>
              <?php if($r['status'] === 'pending'): ?>
                <form method="post" action="cancel_request.php" style="display:inline">
                  <input type="hidden" name="id" value="<?php echo $r['request_id']; ?>">
                  <button class="btn" type="submit" style="background:#d9534f">ยกเลิก</button>
                </form>
              <?php else: echo '-'; endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
</body></html>
