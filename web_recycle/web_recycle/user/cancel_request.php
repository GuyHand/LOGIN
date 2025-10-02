<?php
require '../config.php';
if (!is_logged_in() || is_admin()) redirect('../login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $stmt = $pdo->prepare("SELECT user_id, status FROM pickup_requests WHERE request_id = ?");
    $stmt->execute([$id]);
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($r && $r['user_id'] == $_SESSION['user_id'] && $r['status'] === 'pending') {
        $upd = $pdo->prepare("UPDATE pickup_requests SET status = 'cancelled' WHERE request_id = ?");
        $upd->execute([$id]);
    }
}
redirect('dashboard.php');
