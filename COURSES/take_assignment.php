<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$assesment_id = $_GET['assesment_id'] ?? 0;

$assignment = $pdo->prepare("SELECT a.*, c.course_id FROM assesment a JOIN courses c ON a.course_id=c.course_id WHERE a.assesment_id=?");
$assignment->execute([$assesment_id]);
$assignment = $assignment->fetch();

if (!$assignment) {
    die("Assignment not found");
}

$enrollment = $pdo->prepare("SELECT * FROM enrollment WHERE user_id=? AND course_id=?");
$enrollment->execute([$user_id, $assignment['course_id']]);
$enrollment = $enrollment->fetch();

if (!$enrollment) {
    die("You must be enrolled to take this assignment");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $answers = $_POST['answers'] ?? [];
    $score = 0;
    
    foreach($answers as $question_id => $selected_option) {
        $stmt = $pdo->prepare("SELECT correctoption FROM question WHERE question_id=?");
        $stmt->execute([$question_id]);
        $correct = $stmt->fetchColumn();
        if($selected_option == $correct) {
            $score++;
        }
    }
    
    $stmt = $pdo->prepare("SELECT COALESCE(MAX(attempt_number), 0) + 1 FROM grade WHERE enroll_id=? AND assesment_id=?");
    $stmt->execute([$enrollment['enroll_id'], $assesment_id]);
    $attempt_number = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("INSERT INTO grade (enroll_id, assesment_id, score, attempt_number, submitted_date) VALUES (?, ?, ?, ?, datetime('now'))");
    $stmt->execute([$enrollment['enroll_id'], $assesment_id, $score, $attempt_number]);
    
    header("Location: course_details.php?id=" . $assignment['course_id'] . "&msg=Assignment submitted");
    exit;
}

$questions = $pdo->prepare("SELECT * FROM question WHERE assesment_id=?");
$questions->execute([$assesment_id]);
$questions = $questions->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Take Assignment - TECHGP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="navbar">
        <div class="logo"><a href="home.html"><img src="TECHGP.png"></a>TECHGP</div>
        <div class="nav-links"><a href="home.html">Home</a><a href="my_courses.php">My Courses</a></div>
    </div>

    <div class="container mt-5">
        <h2>📝 <?php echo htmlspecialchars($assignment['title']); ?></h2>
        
        <form method="POST" class="mt-4">
            <?php $q_num = 1; foreach($questions as $q) { ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>Question <?php echo $q_num++; ?>: <?php echo htmlspecialchars($q['question']); ?></h5>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="answers[<?php echo $q['question_id']; ?>]" value="A" required>
                            <label class="form-check-label">A) <?php echo htmlspecialchars($q['optionA']); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="answers[<?php echo $q['question_id']; ?>]" value="B" required>
                            <label class="form-check-label">B) <?php echo htmlspecialchars($q['optionB']); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="answers[<?php echo $q['question_id']; ?>]" value="C" required>
                            <label class="form-check-label">C) <?php echo htmlspecialchars($q['optionC']); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="answers[<?php echo $q['question_id']; ?>]" value="D" required>
                            <label class="form-check-label">D) <?php echo htmlspecialchars($q['optionD']); ?></label>
                        </div>
                    </div>
                </div>
            <?php } ?>
            
            <button type="submit" class="btn btn-success btn-lg">Submit Assignment</button>
            <a href="course_details.php?id=<?php echo $assignment['course_id']; ?>" class="btn btn-secondary btn-lg">Cancel</a>
        </form>
    </div>
</body>
</html>
