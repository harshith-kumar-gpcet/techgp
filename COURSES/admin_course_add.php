<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $instructor_id = $_POST['instructor_id'] ?? null;
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    
    $stmt = $pdo->prepare("INSERT INTO courses (course_title, course_description, instructor_id, is_published) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $description, $instructor_id, $is_published]);
    
    header("Location: admin_dashboard.php?msg=Course added successfully");
    exit;
}

$instructors = $pdo->query("SELECT user_id, fullname, username FROM user WHERE role='instructor'")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course - TECHGP Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="navbar">
        <div class="logo"><a href="admin_dashboard.php"><img src="TECHGP.png"></a>TECHGP Admin</div>
        <div class="nav-links"><a href="admin_dashboard.php">Dashboard</a></div>
    </div>

    <div class="container mt-5">
        <h2>➕ Add New Course</h2>
        <form method="POST" class="mt-4">
            <div class="mb-3">
                <label>Course Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Course Description</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label>Assign Instructor</label>
                <select name="instructor_id" class="form-control">
                    <option value="">-- Select Instructor --</option>
                    <?php foreach($instructors as $inst) { ?>
                        <option value="<?php echo $inst['user_id']; ?>"><?php echo htmlspecialchars($inst['fullname']) . " (@" . htmlspecialchars($inst['username']) . ")"; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_published" class="form-check-input" id="published" checked>
                <label class="form-check-label" for="published">Publish immediately</label>
            </div>
            <button type="submit" class="btn btn-success">Add Course</button>
            <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
