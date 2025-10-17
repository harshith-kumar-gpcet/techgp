<?php
include 'db_connect.php';
session_start();

$user_id = $_SESSION['user_id'] ?? $_GET['user_id'] ?? 0;
$course_id = $_GET['course_id'] ?? 0;

if ($user_id == 0 || $course_id == 0) {
    die("Invalid parameters");
}

try {
    $stmt = $pdo->prepare("SELECT * FROM enrollment WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$user_id, $course_id]);
    
    if ($stmt->fetch()) {
        echo "<script>alert('You are already enrolled in this course!'); window.location.href='course_details.php?id=$course_id';</script>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO enrollment (user_id, course_id, enroll_date, state) 
                VALUES (?, ?, date('now'), 'in_progress')");
        $stmt->execute([$user_id, $course_id]);
        echo "<script>alert('Enrolled successfully!'); window.location.href='course_details.php?id=$course_id';</script>";
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
