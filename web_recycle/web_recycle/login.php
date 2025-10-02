<?php
require 'config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT user_id, password, role, name FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && password_verify($pass, $row['password'])) {
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['name'] = $row['name'];
        if ($row['role'] === 'admin') {
            redirect('admin/dashboard.php');
        } else {
            redirect('user/dashboard.php');
        }
    } else {
        $err = "ข้อมูลไม่ถูกต้อง";
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <div class="container">
    <a href="index.php" class="small">← กลับ</a>
    <h2>เข้าสู่ระบบ</h2>
    <?php if($err) echo "<div class='card' style='border-left:4px solid #f55;'>$err</div>"; ?>
    <?php if(isset($_GET['registered'])) echo "<div class='card' style='border-left:4px solid var(--green)'>สมัครสำเร็จ กรุณาเข้าสู่ระบบ</div>"; ?>
    <form method="post">
      <label>อีเมล</label>
      <input class="input" name="email" type="email" required>
      <label>รหัสผ่าน</label>
      <input class="input" name="password" type="password" required>
      <button class="btn" type="submit">Login</button>
    </form>
  </div>
</body></html>
