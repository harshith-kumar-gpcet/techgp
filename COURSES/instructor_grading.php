<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'instructor') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$instructor_id = $_SESSION['user_id'];
$course_id = $_GET['course_id'] ?? 0;

$submissions = $pdo->prepare("
    SELECT g.*, u.fullname, u.username, c.course_title, a.title as assignment_title,
           (SELECT COUNT(*) FROM question WHERE assesment_id=a.assesment_id) as total_questions
    FROM grade g
    JOIN enrollment e ON g.enroll_id=e.enroll_id
    JOIN user u ON e.user_id=u.user_id
    JOIN courses c ON e.course_id=c.course_id
    JOIN assesment a ON g.assesment_id=a.assesment_id
    WHERE c.instructor_id=? AND c.course_id=?
    ORDER BY g.submitted_date DESC
");
$submissions->execute([$instructor_id, $course_id]);
$submissions = $submissions->fetchAll();

$course = $pdo->prepare("SELECT * FROM courses WHERE course_id=?");
$course->execute([$course_id]);
$course = $course->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grading - TECHGP Instructor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="navbar">
        <div class="logo"><a href="instructor_dashboard.php"><img src="TECHGP.png"></a>TECHGP Instructor</div>
        <div class="nav-links"><a href="instructor_dashboard.php">Dashboard</a><a href="instructor_grading.php">Grading</a></div>
    </div>

    <div class="container mt-5">
        <h2>📊 Assignment Submissions: <?php echo htmlspecialchars($course['course_title'] ?? 'All Courses'); ?></h2>
        
        <table class="table table-striped mt-4">
            <thead>
                <tr><th>Student</th><th>Assignment</th><th>Score</th><th>Percentage</th><th>Status</th><th>Submitted</th><th>Attempt</th></tr>
            </thead>
            <tbody>
                <?php foreach($submissions as $sub) { 
                    $percentage = ($sub['score'] / $sub['total_questions']) * 100;
                    $status = $percentage >= 70 ? '✅ Pass' : '❌ Fail';
                    $badge = $percentage >= 70 ? 'bg-success' : 'bg-danger';
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($sub['fullname']) . " (@" . htmlspecialchars($sub['username']) . ")"; ?></td>
                    <td><?php echo htmlspecialchars($sub['assignment_title']); ?></td>
                    <td><?php echo $sub['score']; ?> / <?php echo $sub['total_questions']; ?></td>
                    <td><?php echo number_format($percentage, 1); ?>%</td>
                    <td><span class="badge <?php echo $badge; ?>"><?php echo $status; ?></span></td>
                    <td><?php echo $sub['submitted_date']; ?></td>
                    <td>Attempt #<?php echo $sub['attempt_number']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
