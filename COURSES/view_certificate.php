<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$course_id = $_GET['course_id'] ?? 0;

$enrollment = $pdo->prepare("SELECT * FROM enrollment WHERE user_id=? AND course_id=?");
$enrollment->execute([$user_id, $course_id]);
$enrollment = $enrollment->fetch();

if (!$enrollment) {
    die("Not enrolled in this course");
}

$course = $pdo->prepare("SELECT * FROM courses WHERE course_id=?");
$course->execute([$course_id]);
$course = $course->fetch();

$assignment = $pdo->prepare("SELECT * FROM assesment WHERE course_id=? LIMIT 1");
$assignment->execute([$course_id]);
$assignment = $assignment->fetch();

$grade = $pdo->prepare("SELECT g.*, (SELECT COUNT(*) FROM question WHERE assesment_id=g.assesment_id) as total_questions FROM grade g WHERE g.enroll_id=? AND g.assesment_id=?");
$grade->execute([$enrollment['enroll_id'], $assignment['assesment_id']]);
$grade = $grade->fetch();

$percentage = ($grade['score'] / $grade['total_questions']) * 100;

if ($percentage < 70) {
    die("Certificate not available. You must score 70% or higher.");
}

$user = $pdo->prepare("SELECT * FROM user WHERE user_id=?");
$user->execute([$user_id]);
$user = $user->fetch();

$stmt = $pdo->prepare("SELECT * FROM certificates WHERE user_id=? AND course_id=?");
$stmt->execute([$user_id, $course_id]);
$existing_cert = $stmt->fetch();

if (!$existing_cert) {
    $stmt = $pdo->prepare("INSERT INTO certificates (user_id, course_id, grade_score, generated_date, file_path) VALUES (?, ?, ?, datetime('now'), 'generated')");
    $stmt->execute([$user_id, $course_id, $percentage]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Certificate - TECHGP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .certificate {
            border: 10px solid #003366;
            padding: 50px;
            max-width: 800px;
            margin: 50px auto;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            text-align: center;
        }
        .certificate h1 { color: #003366; margin-bottom: 30px; }
        .certificate h2 { color: #666; margin: 20px 0; }
        .certificate p { font-size: 18px; line-height: 1.8; }
        .signature { margin-top: 40px; border-top: 2px solid #003366; padding-top: 10px; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <div class="certificate">
            <h1>🎓 CERTIFICATE OF COMPLETION</h1>
            <p>This certifies that</p>
            <h2><?php echo htmlspecialchars($user['fullname']); ?></h2>
            <p>has successfully completed the course</p>
            <h2><?php echo htmlspecialchars($course['course_title']); ?></h2>
            <p>with a score of <strong><?php echo number_format($percentage, 1); ?>%</strong></p>
            <p style="margin-top: 30px;">Issued on: <?php echo date('F d, Y'); ?></p>
            <div class="signature">
                <strong>TECHGP Education</strong><br>
                <small>Authorized Signature</small>
            </div>
        </div>
        <div class="text-center mt-4">
            <button onclick="window.print()" class="btn btn-primary">Print Certificate</button>
            <a href="my_courses.php" class="btn btn-secondary">Back to My Courses</a>
        </div>
    </div>
</body>
</html>
