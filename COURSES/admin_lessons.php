<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$module_id = $_GET['module_id'] ?? 0;
$module = $pdo->prepare("SELECT m.*, c.course_title FROM modules m JOIN courses c ON m.course_id=c.course_id WHERE m.module_id=?");
$module->execute([$module_id]);
$module = $module->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_lesson'])) {
    $stmt = $pdo->prepare("INSERT INTO lessons (module_id, lesson_title, video_link, lesson_order) VALUES (?, ?, ?, ?)");
    $stmt->execute([$module_id, $_POST['lesson_title'], $_POST['video_link'], $_POST['lesson_order']]);
    header("Location: admin_lessons.php?module_id=$module_id&msg=Lesson added");
    exit;
}

$lessons = $pdo->prepare("SELECT * FROM lessons WHERE module_id=? ORDER BY lesson_order");
$lessons->execute([$module_id]);
$lessons = $lessons->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Lessons - TECHGP Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="navbar">
        <div class="logo"><a href="admin_dashboard.php"><img src="TECHGP.png"></a>TECHGP Admin</div>
        <div class="nav-links"><a href="admin_dashboard.php">Dashboard</a></div>
    </div>

    <div class="container mt-5">
        <h2>🎥 Lessons for Module: <?php echo htmlspecialchars($module['module_title']); ?></h2>
        <p class="text-muted">Course: <?php echo htmlspecialchars($module['course_title']); ?></p>
        
        <div class="card mt-4 mb-4">
            <div class="card-body">
                <h5>Add New Lesson</h5>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <input type="text" name="lesson_title" class="form-control" placeholder="Lesson Title" required>
                        </div>
                        <div class="col-md-5">
                            <input type="url" name="video_link" class="form-control" placeholder="YouTube Video Link" required>
                        </div>
                        <div class="col-md-1">
                            <input type="number" name="lesson_order" class="form-control" placeholder="Order" required>
                        </div>
                        <div class="col-md-1">
                            <button type="submit" name="add_lesson" class="btn btn-success w-100">Add</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-striped">
            <thead>
                <tr><th>Order</th><th>Lesson Title</th><th>Video Link</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($lessons as $lesson) { ?>
                <tr>
                    <td><?php echo $lesson['lesson_order']; ?></td>
                    <td><?php echo htmlspecialchars($lesson['lesson_title']); ?></td>
                    <td><a href="<?php echo htmlspecialchars($lesson['video_link']); ?>" target="_blank">View</a></td>
                    <td>
                        <a href="admin_lesson_delete.php?id=<?php echo $lesson['lesson_id']; ?>&module_id=<?php echo $module_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete lesson?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
