<?php
include 'connection.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        header("Location: ../INTERFACE/login.php?error=" . urlencode("❌ Please fill in both fields."));
        exit();
    }

    try {
        $sql = "SELECT * FROM user WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if ($row && password_verify($password, $row['password'])) {
            $_SESSION["user_id"] = $row['user_id'];
            $_SESSION["role"] = $row['role'];
            
            if ($row['role'] == 'admin') {
                header("Location: ../COURSES/admin_dashboard.php");
            } elseif ($row['role'] == 'instructor') {
                header("Location: ../COURSES/instructor_dashboard.php");
            } else {
                header("Location: ../COURSES/home.html");
            }
            exit();
        } else {
            header("Location: ../INTERFACE/login.php?error=" . urlencode("❌ Invalid email or password."));
            exit();
        }
    } catch(PDOException $e) {
        header("Location: ../INTERFACE/login.php?error=" . urlencode("❌ Database error."));
        exit();
    }
} else {
    echo "❌ Invalid request method.";
}
?>
