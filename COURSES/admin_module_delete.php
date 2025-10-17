<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$module_id = $_GET['id'] ?? 0;
$course_id = $_GET['course_id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM modules WHERE module_id=?");
$stmt->execute([$module_id]);

header("Location: admin_modules.php?course_id=$course_id&msg=Module deleted");
exit;
?>
