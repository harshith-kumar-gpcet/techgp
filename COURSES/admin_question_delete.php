<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$question_id = $_GET['id'] ?? 0;
$assesment_id = $_GET['assesment_id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM question WHERE question_id=?");
$stmt->execute([$question_id]);

header("Location: admin_questions.php?assesment_id=$assesment_id&msg=Question deleted");
exit;
?>
