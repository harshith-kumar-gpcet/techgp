<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$course_id = $_GET['course_id'] ?? 0;
$course = $pdo->prepare("SELECT * FROM courses WHERE course_id=?");
$course->execute([$course_id]);
$course = $course->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_assignment'])) {
    $stmt = $pdo->prepare("INSERT INTO assesment (course_id, title) VALUES (?, ?)");
    $stmt->execute([$course_id, $_POST['title']]);
    header("Location: admin_assignments.php?course_id=$course_id&msg=Assignment added");
    exit;
}

$assignments = $pdo->prepare("SELECT * FROM assesment WHERE course_id=?");
$assignments->execute([$course_id]);
$assignments = $assignments->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Assignments - TECHGP Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="navbar">
        <div class="logo"><a href="admin_dashboard.php"><img src="TECHGP.png"></a>TECHGP Admin</div>
        <div class="nav-links"><a href="admin_dashboard.php">Dashboard</a></div>
    </div>

    <div class="container mt-5">
        <h2>📝 Assignments for: <?php echo htmlspecialchars($course['course_title']); ?></h2>
        
        <div class="card mt-4 mb-4">
            <div class="card-body">
                <h5>Add New Assignment</h5>
                <form method="POST" class="row g-3">
                    <div class="col-md-10">
                        <input type="text" name="title" class="form-control" placeholder="Assignment Title" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="add_assignment" class="btn btn-success w-100">Add</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-striped">
            <thead>
                <tr><th>ID</th><th>Title</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($assignments as $assignment) { ?>
                <tr>
                    <td><?php echo $assignment['assesment_id']; ?></td>
                    <td><?php echo htmlspecialchars($assignment['title']); ?></td>
                    <td>
                        <a href="admin_questions.php?assesment_id=<?php echo $assignment['assesment_id']; ?>" class="btn btn-sm btn-info">Questions</a>
                        <a href="admin_assignment_delete.php?id=<?php echo $assignment['assesment_id']; ?>&course_id=<?php echo $course_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete assignment?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
