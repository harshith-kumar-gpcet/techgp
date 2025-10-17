<?php
include 'connection.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname         = $_POST['fullname'];
    $username         = $_POST['username'];
    $email            = $_POST['email'];
    $phone            = $_POST['phone'];
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        die("❌ Passwords do not match. <a href='../INTERFACE/registration.html'>Go back</a>");
    }

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    try {
        $sql = "INSERT INTO user (fullname, email, password, username, phone, role) VALUES (?, ?, ?, ?, ?, 'student')";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$fullname, $email, $hashed_password, $username, $phone]);
        
        $user_id = $conn->lastInsertId();
        $_SESSION['user_id'] = $user_id;
        $_SESSION['role'] = 'student';
        
        header("Location: ../COURSES/home.html");
        exit;
    } catch(PDOException $e) {
        die("❌ Error: " . $e->getMessage());
    }
} else {
    die("❌ Invalid request method.");
}
?>
