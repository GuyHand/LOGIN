<?php
require '../config.php';
if (is_logged_in() && is_admin()) redirect('dashboard.php');
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $stmt = $pdo->prepare("SELECT user_id,password,role,name FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($r && password_verify($pass, $r['password']) && $r['role']==='admin') {
        $_SESSION['user_id']=$r['user_id'];
        $_SESSION['role']=$r['role'];
        $_SESSION['name']=$r['name'];
        redirect('dashboard.php');
    } else $err='ข้อมูลไม่ถูกต้องหรือไม่ได้เป็น admin';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Login</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">
  <h2>Admin Login</h2>
  <?php if($err) echo "<div class='card' style='border-left:4px solid #f55;'>$err</div>"; ?>
  <form method="post">
    <label>อีเมล</label><input class="input" name="email" type="email" required>
    <label>รหัสผ่าน</label><input class="input" name="password" type="password" required>
    <button class="btn" type="submit">Login</button>
  </form>
</div>
</body></html>
