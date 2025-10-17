<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'instructor') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$course_id = $_GET['course_id'] ?? 0;

$students = $pdo->prepare("
    SELECT u.*, e.enroll_date, e.state
    FROM enrollment e
    JOIN user u ON e.user_id=u.user_id
    WHERE e.course_id=?
    ORDER BY e.enroll_date DESC
");
$students->execute([$course_id]);
$students = $students->fetchAll();

$course = $pdo->prepare("SELECT * FROM courses WHERE course_id=?");
$course->execute([$course_id]);
$course = $course->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students - TECHGP Instructor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="navbar">
        <div class="logo"><a href="instructor_dashboard.php"><img src="TECHGP.png"></a>TECHGP Instructor</div>
        <div class="nav-links"><a href="instructor_dashboard.php">Dashboard</a></div>
    </div>

    <div class="container mt-5">
        <h2>👨‍🎓 Enrolled Students: <?php echo htmlspecialchars($course['course_title']); ?></h2>
        
        <table class="table table-striped mt-4">
            <thead>
                <tr><th>ID</th><th>Full Name</th><th>Email</th><th>Enrolled Date</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach($students as $student) { ?>
                <tr>
                    <td><?php echo $student['user_id']; ?></td>
                    <td><?php echo htmlspecialchars($student['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                    <td><?php echo $student['enroll_date']; ?></td>
                    <td><?php echo ucfirst($student['state']); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
