<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$user_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM user WHERE user_id=? AND role != 'admin'");
$stmt->execute([$user_id]);

header("Location: admin_users.php?msg=User deleted");
exit;
?>
