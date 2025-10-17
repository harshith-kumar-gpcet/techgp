<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$assesment_id = $_GET['assesment_id'] ?? 0;
$assignment = $pdo->prepare("SELECT a.*, c.course_title FROM assesment a JOIN courses c ON a.course_id=c.course_id WHERE a.assesment_id=?");
$assignment->execute([$assesment_id]);
$assignment = $assignment->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_question'])) {
    $stmt = $pdo->prepare("INSERT INTO question (assesment_id, question, optionA, optionB, optionC, optionD, correctoption) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$assesment_id, $_POST['question'], $_POST['optionA'], $_POST['optionB'], $_POST['optionC'], $_POST['optionD'], $_POST['correctoption']]);
    header("Location: admin_questions.php?assesment_id=$assesment_id&msg=Question added");
    exit;
}

$questions = $pdo->prepare("SELECT * FROM question WHERE assesment_id=?");
$questions->execute([$assesment_id]);
$questions = $questions->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Questions - TECHGP Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="navbar">
        <div class="logo"><a href="admin_dashboard.php"><img src="TECHGP.png"></a>TECHGP Admin</div>
        <div class="nav-links"><a href="admin_dashboard.php">Dashboard</a></div>
    </div>

    <div class="container mt-5">
        <h2>❓ Questions for: <?php echo htmlspecialchars($assignment['title']); ?></h2>
        <p class="text-muted">Course: <?php echo htmlspecialchars($assignment['course_title']); ?></p>
        
        <div class="card mt-4 mb-4">
            <div class="card-body">
                <h5>Add New Question</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label>Question</label>
                        <input type="text" name="question" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3"><label>Option A</label><input type="text" name="optionA" class="form-control" required></div>
                        <div class="col-md-3 mb-3"><label>Option B</label><input type="text" name="optionB" class="form-control" required></div>
                        <div class="col-md-3 mb-3"><label>Option C</label><input type="text" name="optionC" class="form-control" required></div>
                        <div class="col-md-3 mb-3"><label>Option D</label><input type="text" name="optionD" class="form-control" required></div>
                    </div>
                    <div class="mb-3">
                        <label>Correct Option</label>
                        <select name="correctoption" class="form-control" required>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                    <button type="submit" name="add_question" class="btn btn-success">Add Question</button>
                </form>
            </div>
        </div>

        <table class="table table-striped">
            <thead>
                <tr><th>ID</th><th>Question</th><th>Options</th><th>Correct</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($questions as $q) { ?>
                <tr>
                    <td><?php echo $q['question_id']; ?></td>
                    <td><?php echo htmlspecialchars($q['question']); ?></td>
                    <td>
                        A: <?php echo htmlspecialchars($q['optionA']); ?><br>
                        B: <?php echo htmlspecialchars($q['optionB']); ?><br>
                        C: <?php echo htmlspecialchars($q['optionC']); ?><br>
                        D: <?php echo htmlspecialchars($q['optionD']); ?>
                    </td>
                    <td><strong><?php echo $q['correctoption']; ?></strong></td>
                    <td>
                        <a href="admin_question_delete.php?id=<?php echo $q['question_id']; ?>&assesment_id=<?php echo $assesment_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete question?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
