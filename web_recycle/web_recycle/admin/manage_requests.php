<?php
require '../config.php';
if (!is_logged_in() || !is_admin()) redirect('admin_login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']); $act = $_POST['act'];
    if ($act === 'accept') $pdo->prepare("UPDATE pickup_requests SET status='accepted' WHERE request_id = ?")->execute([$id]);
    if ($act === 'cancel') $pdo->prepare("UPDATE pickup_requests SET status='cancelled' WHERE request_id = ?")->execute([$id]);
    redirect('manage_requests.php');
}

$requests = $pdo->query("SELECT p.*, u.name, u.email FROM pickup_requests p JOIN users u ON p.user_id=u.user_id ORDER BY p.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Manage Requests</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">
  <a href="dashboard.php" class="small">← กลับ</a>
  <h2>Manage Requests</h2>
  <table class="table">
    <thead><tr><th>ID</th><th>ลูกค้า</th><th>ประเภท</th><th>รูป</th><th>ตำแหน่ง</th><th>สถานะ</th><th>จัดการ</th></tr></thead>
    <tbody>
      <?php foreach($requests as $r): ?>
        <tr>
          <td><?php echo $r['request_id']; ?></td>
          <td><?php echo htmlspecialchars($r['name']); ?></td>
          <td><?php echo htmlspecialchars($r['item_type']); ?></td>
          <td><?php if($r['image_path']) echo '<img src="../'.htmlspecialchars($r['image_path']).'" style="height:50px">'; ?></td>
          <td><?php echo $r['latitude']?round($r['latitude'],6):'-'; ?>, <?php echo $r['longitude']?round($r['longitude'],6):'-'; ?></td>
          <td><?php echo $r['status']; ?></td>
          <td>
            <form method="post" style="display:inline">
              <input type="hidden" name="id" value="<?php echo $r['request_id']; ?>">
              <button name="act" value="accept" class="btn">Accept</button>
            </form>
            <form method="post" style="display:inline">
              <input type="hidden" name="id" value="<?php echo $r['request_id']; ?>">
              <button name="act" value="cancel" class="btn" style="background:#d9534f">Cancel</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body></html>
