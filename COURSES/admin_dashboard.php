<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php?error=" . urlencode("Access denied. Admin only."));
    exit;
}

$stats = [
    'total_courses' => $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn(),
    'total_students' => $pdo->query("SELECT COUNT(*) FROM user WHERE role='student'")->fetchColumn(),
    'total_enrollments' => $pdo->query("SELECT COUNT(*) FROM enrollment")->fetchColumn(),
    'total_instructors' => $pdo->query("SELECT COUNT(*) FROM user WHERE role='instructor'")->fetchColumn()
];

$courses = $pdo->query("SELECT c.*, u.username as instructor_name 
                        FROM courses c 
                        LEFT JOIN user u ON c.instructor_id = u.user_id 
                        ORDER BY c.course_id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - TECHGP</title>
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
            <a href="admin_dashboard.php"><img src="TECHGP.png" alt="TECHGP Logo"></a>
            TECHGP Admin
        </div>
        <div class="nav-links">
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_users.php">Users</a>
            <a href="../INTERFACE/interface.html">Logout</a>
        </div>
    </div>

    <div class="container mt-5">
        <h2 class="mb-4">📊 Admin Dashboard</h2>
        
        <div class="row">
            <div class="col-md-3"><div class="stats-card"><h3><?php echo $stats['total_courses']; ?></h3><p>Total Courses</p></div></div>
            <div class="col-md-3"><div class="stats-card"><h3><?php echo $stats['total_students']; ?></h3><p>Total Students</p></div></div>
            <div class="col-md-3"><div class="stats-card"><h3><?php echo $stats['total_enrollments']; ?></h3><p>Total Enrollments</p></div></div>
            <div class="col-md-3"><div class="stats-card"><h3><?php echo $stats['total_instructors']; ?></h3><p>Total Instructors</p></div></div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>📚 Manage Courses</h3>
            <a href="admin_course_add.php" class="btn btn-success">+ Add New Course</a>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Instructor</th>
                    <th>Published</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($courses as $course) { ?>
                <tr>
                    <td><?php echo $course['course_id']; ?></td>
                    <td><?php echo htmlspecialchars($course['course_title']); ?></td>
                    <td><?php echo htmlspecialchars($course['instructor_name'] ?? 'Unassigned'); ?></td>
                    <td><?php echo $course['is_published'] ? '✅ Yes' : '❌ No'; ?></td>
                    <td>
                        <a href="admin_course_edit.php?id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="admin_modules.php?course_id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-info">Modules</a>
                        <a href="admin_assignments.php?course_id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-warning">Assignments</a>
                        <a href="admin_course_delete.php?id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this course?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
