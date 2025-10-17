<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'instructor') {
    header("Location: ../INTERFACE/login.php?error=" . urlencode("Access denied. Instructor only."));
    exit;
}

$instructor_id = $_SESSION['user_id'];

$my_courses = $pdo->prepare("SELECT * FROM courses WHERE instructor_id=?");
$my_courses->execute([$instructor_id]);
$my_courses = $my_courses->fetchAll();

$stats = [
    'my_courses' => count($my_courses),
    'total_students' => $pdo->prepare("SELECT COUNT(DISTINCT e.user_id) FROM enrollment e JOIN courses c ON e.course_id=c.course_id WHERE c.instructor_id=?"),
    'pending_grades' => $pdo->prepare("SELECT COUNT(*) FROM grade g JOIN enrollment e ON g.enroll_id=e.enroll_id JOIN courses c ON e.course_id=c.course_id WHERE c.instructor_id=? AND g.score IS NULL")
];
$stats['total_students']->execute([$instructor_id]);
$stats['total_students'] = $stats['total_students']->fetchColumn();
$stats['pending_grades']->execute([$instructor_id]);
$stats['pending_grades'] = $stats['pending_grades']->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Instructor Dashboard - TECHGP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
    <style>
        .stats-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; }
        .stats-card h3 { font-size: 2.5rem; margin: 0; }
        .stats-card p { margin: 0; opacity: 0.9; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <a href="instructor_dashboard.php"><img src="TECHGP.png" alt="TECHGP Logo"></a>
            TECHGP Instructor
        </div>
        <div class="nav-links">
            <a href="instructor_dashboard.php">Dashboard</a>
            <a href="instructor_grading.php">Grading</a>
            <a href="../INTERFACE/interface.html">Logout</a>
        </div>
    </div>

    <div class="container mt-5">
        <h2 class="mb-4">👨‍🏫 Instructor Dashboard</h2>
        
        <div class="row">
            <div class="col-md-4"><div class="stats-card"><h3><?php echo $stats['my_courses']; ?></h3><p>My Courses</p></div></div>
            <div class="col-md-4"><div class="stats-card"><h3><?php echo $stats['total_students']; ?></h3><p>Total Students</p></div></div>
            <div class="col-md-4"><div class="stats-card"><h3><?php echo $stats['pending_grades']; ?></h3><p>Pending Grades</p></div></div>
        </div>

        <h3 class="mt-4">📚 My Courses</h3>
        <table class="table table-striped mt-3">
            <thead>
                <tr><th>ID</th><th>Title</th><th>Description</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($my_courses as $course) { ?>
                <tr>
                    <td><?php echo $course['course_id']; ?></td>
                    <td><?php echo htmlspecialchars($course['course_title']); ?></td>
                    <td><?php echo htmlspecialchars(substr($course['course_description'], 0, 100)); ?>...</td>
                    <td>
                        <a href="instructor_students.php?course_id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-info">Students</a>
                        <a href="instructor_grading.php?course_id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-warning">Grade</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
