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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_module'])) {
    $stmt = $pdo->prepare("INSERT INTO modules (course_id, module_title, module_order) VALUES (?, ?, ?)");
    $stmt->execute([$course_id, $_POST['module_title'], $_POST['module_order']]);
    header("Location: admin_modules.php?course_id=$course_id&msg=Module added");
    exit;
}

$modules = $pdo->prepare("SELECT * FROM modules WHERE course_id=? ORDER BY module_order");
$modules->execute([$course_id]);
$modules = $modules->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Modules - TECHGP Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="navbar">
        <div class="logo"><a href="admin_dashboard.php"><img src="TECHGP.png"></a>TECHGP Admin</div>
        <div class="nav-links"><a href="admin_dashboard.php">Dashboard</a></div>
    </div>

    <div class="container mt-5">
        <h2>📦 Modules for: <?php echo htmlspecialchars($course['course_title']); ?></h2>
        
        <div class="card mt-4 mb-4">
            <div class="card-body">
                <h5>Add New Module</h5>
                <form method="POST" class="row g-3">
                    <div class="col-md-8">
                        <input type="text" name="module_title" class="form-control" placeholder="Module Title" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="module_order" class="form-control" placeholder="Order" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="add_module" class="btn btn-success w-100">Add</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-striped">
            <thead>
                <tr><th>Order</th><th>Module Title</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($modules as $module) { ?>
                <tr>
                    <td><?php echo $module['module_order']; ?></td>
                    <td><?php echo htmlspecialchars($module['module_title']); ?></td>
                    <td>
                        <a href="admin_lessons.php?module_id=<?php echo $module['module_id']; ?>" class="btn btn-sm btn-info">Lessons</a>
                        <a href="admin_module_delete.php?id=<?php echo $module['module_id']; ?>&course_id=<?php echo $course_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete module?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
