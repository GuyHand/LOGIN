<?php
require 'config.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>รับซื้อของเก่าออนไลน์</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <div style="display:flex;align-items:center;gap:12px">
        <img src="assets/logo.svg" class="logo" alt="logo">
        <h1>รับซื้อของเก่าออนไลน์</h1>
      </div>
      <div>
        <?php if(is_logged_in()): ?>
          <a class="btn" href="<?php echo is_admin() ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>">Dashboard</a>
          <a class="btn" href="logout.php">Logout</a>
        <?php else: ?>
          <a class="btn" href="login.php">Login</a>
          <a class="btn" href="register.php">Register</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <h3>บริการรับซื้อของเก่า — ถึงบ้านคุณ</h3>
      <p>ส่งรูปของเก่า ปักที่อยู่ด้วย Google Maps เลือกชนิดของของเก่า ทีมงานจะติดต่อกลับ</p>
      <p class="small">โทนสี: สีเขียว — พร้อมใช้งาน</p>
    </div>

    <div class="card">
      <h4>ขั้นตอนใช้งาน</h4>
      <ol>
        <li>สมัครสมาชิก / เข้าสู่ระบบ</li>
        <li>ไปที่หน้า "Request Pickup" ใส่ข้อมูลและปักหมุดตำแหน่ง</li>
        <li>รอแอดมินตอบรับ หรือดูสถานะใน Dashboard</li>
      </ol>
    </div>
  </div>
</body>
</html>
