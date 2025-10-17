<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$assesment_id = $_GET['id'] ?? 0;
$course_id = $_GET['course_id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM assesment WHERE assesment_id=?");
$stmt->execute([$assesment_id]);

header("Location: admin_assignments.php?course_id=$course_id&msg=Assignment deleted");
exit;
?>
