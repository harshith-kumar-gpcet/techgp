<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$course_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM courses WHERE course_id=?");
$stmt->execute([$course_id]);

header("Location: admin_dashboard.php?msg=Course deleted successfully");
exit;
?>
