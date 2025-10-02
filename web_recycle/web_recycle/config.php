<?php
// config.php
session_start();

$DB_HOST = 'localhost';
$DB_NAME = 'web_recycle';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    die("DB connect error: " . $e->getMessage());
}

function is_logged_in(){
    return isset($_SESSION['user_id']);
}
function is_admin(){
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
}
function redirect($url){
    header("Location: $url");
    exit;
}
?>