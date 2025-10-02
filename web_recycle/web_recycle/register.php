<?php
require 'config.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (!$name || !$email || !$pass) $errors[] = "กรุณากรอกข้อมูลให้ครบ";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "อีเมลไม่ถูกต้อง";

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "อีเมลนี้มีผู้ใช้งานแล้ว";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $ins->execute([$name,$email,$hash]);
            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>สมัครสมาชิก</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<div class="container">
  <a href="index.php" class="small">← กลับ</a>
  <h2>สมัครสมาชิก</h2>
  <?php if(!empty($errors)): foreach($errors as $e) echo "<div class='card' style='border-left:4px solid #f55;'>".htmlspecialchars($e)."</div>"; endforeach; ?>
  <form method="post">
    <label>ชื่อ</label>
    <input class="input" name="name" required>
    <label>อีเมล</label>
    <input class="input" name="email" type="email" required>
    <label>รหัสผ่าน</label>
    <input class="input" name="password" type="password" required>
    <button class="btn" type="submit">สมัคร</button>
  </form>
</div>
</body>
</html>
