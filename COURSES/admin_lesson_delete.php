<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$lesson_id = $_GET['id'] ?? 0;
$module_id = $_GET['module_id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM lessons WHERE lesson_id=?");
$stmt->execute([$lesson_id]);

header("Location: admin_lessons.php?module_id=$module_id&msg=Lesson deleted");
exit;
?>
