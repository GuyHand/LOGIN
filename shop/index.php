<?php
session_start(); // เริ่มต้น session เพื่อจัดการการเข้าสู่ระบบ
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">

</head>
<body>
    <h1>ยินดีต้อนรับสู่หน้าหลัก</h1>
    <p>ชื่อผู้ใช้</p><?=htmlspecialchars($_SESSION['username'])?>(<?= $_SESSION['role'] ?>)</p>
    <div>
    <a href="logout.php">ออกจากระบบ</a>

    </div>
    <script scr="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>