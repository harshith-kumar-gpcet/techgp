<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$enrollments = $pdo->prepare("SELECT * FROM enrollment WHERE user_id=?");
$enrollments->execute([$user_id]);
$enrollments = $enrollments->fetchAll();

$progress_data = [];

foreach ($enrollments as $enrollment) {
    $course_id = $enrollment['course_id'];
    
    $course = $pdo->prepare("SELECT * FROM courses WHERE course_id=?");
    $course->execute([$course_id]);
    $course = $course->fetch();
    
    $total_lessons = $pdo->prepare("SELECT COUNT(DISTINCT l.lesson_id) FROM lessons l JOIN modules m ON l.module_id=m.module_id WHERE m.course_id=?");
    $total_lessons->execute([$course_id]);
    $total_lessons = $total_lessons->fetchColumn();
    
    $completed_lessons = $pdo->prepare("SELECT COUNT(DISTINCT lp.lesson_id) FROM lesson_progress lp JOIN lessons l ON lp.lesson_id=l.lesson_id JOIN modules m ON l.module_id=m.module_id WHERE m.course_id=? AND lp.user_id=? AND lp.completed=1");
    $completed_lessons->execute([$course_id, $user_id]);
    $completed_lessons = $completed_lessons->fetchColumn();
    
    $total_modules = $pdo->prepare("SELECT COUNT(*) FROM modules WHERE course_id=?");
    $total_modules->execute([$course_id]);
    $total_modules = $total_modules->fetchColumn();
    
    $completed_modules = $pdo->prepare("SELECT COUNT(DISTINCT mp.module_id) FROM module_progress mp JOIN modules m ON mp.module_id=m.module_id WHERE m.course_id=? AND mp.user_id=? AND mp.completed=1");
    $completed_modules->execute([$course_id, $user_id]);
    $completed_modules = $completed_modules->fetchColumn();
    
    $assignment_score = null;
    $assignment_status = 'Not Attempted';
    
    $assignment = $pdo->prepare("SELECT * FROM assesment WHERE course_id=? LIMIT 1");
    $assignment->execute([$course_id]);
    $assignment = $assignment->fetch();
    
    if ($assignment) {
        $grade = $pdo->prepare("SELECT g.*, (SELECT COUNT(*) FROM question WHERE assesment_id=g.assesment_id) as total_questions FROM grade g WHERE g.enroll_id=? AND g.assesment_id=? ORDER BY g.submitted_date DESC LIMIT 1");
        $grade->execute([$enrollment['enroll_id'], $assignment['assesment_id']]);
        $grade = $grade->fetch();
        
        if ($grade) {
            $percentage = ($grade['score'] / $grade['total_questions']) * 100;
            $assignment_score = number_format($percentage, 1) . '%';
            $assignment_status = $percentage >= 70 ? 'Passed' : 'Failed';
        }
    }
    
    $overall_progress = $total_lessons > 0 ? ($completed_lessons / $total_lessons) * 100 : 0;
    
    $progress_data[] = [
        'course_title' => $course['course_title'],
        'course_id' => $course_id,
        'total_lessons' => $total_lessons,
        'completed_lessons' => $completed_lessons,
        'total_modules' => $total_modules,
        'completed_modules' => $completed_modules,
        'overall_progress' => $overall_progress,
        'assignment_score' => $assignment_score,
        'assignment_status' => $assignment_status
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Progress - TECHGP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
    <style>
        .progress-card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .progress-bar-custom { height: 25px; border-radius: 12px; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo"><a href="home.html"><img src="TECHGP.png"></a>TECHGP</div>
        <div class="nav-links">
            <a href="home.html">Home</a>
            <a href="my_courses.php">My Courses</a>
            <a href="progress.php">Progress</a>
            <div class="dropdown">
                <button class="dropbtn" id="profileBtn">
                    <img src="profile.jpg" alt="Profile">
                </button>
                <div class="dropdown-content" id="dropdownMenu">
                    <a href="profile.php">Profile</a>
                    <a href="my_courses.php">My Courses</a>
                    <a href="progress.php">Progress</a>
                    <a href="#">Settings</a>
                    <a href="../INTERFACE/interface.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <h2 class="mb-4">📊 My Learning Progress</h2>
        
        <?php if (count($progress_data) > 0) { ?>
            <?php foreach($progress_data as $data) { ?>
                <div class="progress-card">
                    <h4><?php echo htmlspecialchars($data['course_title']); ?></h4>
                    
                    <div class="row mt-3">
                        <div class="col-md-3">
                            <strong>Modules:</strong> <?php echo $data['completed_modules']; ?> / <?php echo $data['total_modules']; ?>
                        </div>
                        <div class="col-md-3">
                            <strong>Lessons:</strong> <?php echo $data['completed_lessons']; ?> / <?php echo $data['total_lessons']; ?>
                        </div>
                        <div class="col-md-3">
                            <strong>Assignment:</strong> <?php echo $data['assignment_score'] ?? 'N/A'; ?>
                        </div>
                        <div class="col-md-3">
                            <strong>Status:</strong> 
                            <?php if ($data['assignment_status'] == 'Passed') { ?>
                                <span class="badge bg-success"><?php echo $data['assignment_status']; ?></span>
                            <?php } elseif ($data['assignment_status'] == 'Failed') { ?>
                                <span class="badge bg-danger"><?php echo $data['assignment_status']; ?></span>
                            <?php } else { ?>
                                <span class="badge bg-secondary"><?php echo $data['assignment_status']; ?></span>
                            <?php } ?>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <strong>Overall Progress:</strong>
                        <div class="progress progress-bar-custom mt-2">
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $data['overall_progress']; ?>%" aria-valuenow="<?php echo $data['overall_progress']; ?>" aria-valuemin="0" aria-valuemax="100">
                                <?php echo number_format($data['overall_progress'], 1); ?>%
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="course_details.php?id=<?php echo $data['course_id']; ?>" class="btn btn-primary">Continue Learning</a>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="alert alert-info">
                You haven't enrolled in any courses yet. <a href="courses.php">Browse Courses</a>
            </div>
        <?php } ?>
    </div>

    <script>
        const profileBtn = document.getElementById("profileBtn");
        const dropdownMenu = document.getElementById("dropdownMenu");
        profileBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            dropdownMenu.classList.toggle("show");
        });
        document.addEventListener("click", () => dropdownMenu.classList.remove("show"));
    </script>
</body>
</html>
