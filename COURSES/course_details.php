<?php
include 'db_connect.php';
session_start();

$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user_id = $_SESSION["user_id"] ?? 0;

if ($course_id === 0) {
    die("Invalid course ID");
}

$course = $pdo->prepare("SELECT * FROM courses WHERE course_id = ?");
$course->execute([$course_id]);
$course = $course->fetch();

if (!$course) {
    die("Course not found");
}

$modules_sql = "
    SELECT m.module_id, m.module_title, l.lesson_id, l.lesson_title, l.video_link 
    FROM modules m
    LEFT JOIN lessons l ON m.module_id = l.module_id
    WHERE m.course_id = ?
    ORDER BY m.module_order, l.lesson_order
";
$stmt = $pdo->prepare($modules_sql);
$stmt->execute([$course_id]);
$modules = $stmt->fetchAll();

$course_structure = [];
$total_lessons = 0;
foreach ($modules as $row) {
    $course_structure[$row['module_id']]['module_title'] = $row['module_title'];
    if ($row['lesson_id']) {
        $course_structure[$row['module_id']]['lessons'][] = [
            'lesson_id' => $row['lesson_id'],
            'lesson_title' => $row['lesson_title'],
            'video_link' => $row['video_link']
        ];
        $total_lessons++;
    }
}

$lesson_progress = [];
$module_progress = [];
if ($user_id > 0) {
    $stmt = $pdo->prepare("SELECT lesson_id FROM lesson_progress WHERE user_id = ? AND completed = 1");
    $stmt->execute([$user_id]);
    $lesson_progress = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $stmt = $pdo->prepare("SELECT module_id FROM module_progress WHERE user_id = ? AND completed = 1");
    $stmt->execute([$user_id]);
    $module_progress = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

$stmt = $pdo->prepare("SELECT * FROM enrollment WHERE user_id = ? AND course_id = ?");
$stmt->execute([$user_id, $course_id]);
$enrollment = $stmt->fetch();
$is_enrolled = $enrollment ? true : false;

$all_lessons_complete = ($total_lessons > 0 && count($lesson_progress) >= $total_lessons);

$assignments = $pdo->prepare("SELECT * FROM assesment WHERE course_id = ?");
$assignments->execute([$course_id]);
$assignments = $assignments->fetchAll();

$user_grades = [];
if ($is_enrolled && count($assignments) > 0) {
    $stmt = $pdo->prepare("SELECT g.*, a.title FROM grade g JOIN assesment a ON g.assesment_id=a.assesment_id WHERE g.enroll_id=?");
    $stmt->execute([$enrollment['enroll_id']]);
    while($grade = $stmt->fetch()) {
        $user_grades[$grade['assesment_id']] = $grade;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($course['course_title']); ?> - Course Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; margin:0; padding:0; font-family: Arial, sans-serif; }
.navbar {
  display: flex; justify-content: space-between; align-items: center;
  background-color: #003366; padding: 10px 20px; color: white; position: relative; z-index: 1000;
}
.navbar .logo { display: flex; align-items: center; font-weight: bold; font-size: 20px; }
.navbar .logo img { width: 40px; height: 40px; border-radius: 50%; margin-right: 10px; }
.nav-links { display: flex; align-items: center; gap: 15px; }
.nav-links a { color: white; text-decoration: none; font-weight: 500; }
.nav-links a:hover { text-decoration: underline; }
.hamburger { display: none; flex-direction: column; cursor: pointer; gap: 4px; }
.hamburger div { width: 25px; height: 3px; background-color: white; border-radius: 2px; }
.dropdown { position: relative; display: inline-block; }
.profile-img {
    width: 40px; height: 40px; border-radius: 50%; object-fit: cover; cursor: pointer;
    border: 2px solid white; transition: transform 0.2s;
}
.profile-img:hover { transform: scale(1.1); }
.dropdown-content {
    display: none; position: absolute; right: 0; background-color: #f9f9f9;
    min-width: 150px; box-shadow: 0px 8px 16px rgba(0,0,0,0.2); z-index: 1000;
}
.dropdown-content a { color: black; padding: 8px 12px; text-decoration: none; display: block; }
.dropdown-content a:hover { background-color: #ddd; }
.show { display: block; }
.sidebar { height: 100vh; overflow-y: auto; background: #fff; border-right: 1px solid #ddd; padding: 20px; }
.lesson-btn { cursor: pointer; display: flex; justify-content: space-between; align-items: center; padding: 8px; margin-bottom: 5px; border-radius: 5px; }
.lesson-btn:hover { background: #f0f0f0; }
.module-checkbox { margin-right: 10px; }
.lesson-checkbox {
    appearance: none; -webkit-appearance: none;
    width: 18px; height: 18px; border: 2px solid #5a5b62ff; border-radius: 4px; position: relative;
    cursor: pointer; margin-left: 10px; outline: none; display: inline-block;
}
.lesson-checkbox:checked { background-color: #1a73e8; border-color: #0c4ca3; }
.lesson-checkbox:checked::after {
    content: '✓'; color: white; position: absolute;
    top: 50%; left: 50%; transform: translate(-50%, -50%);
    font-size: 14px; line-height: 1;
}
.current-lesson { background-color: #e9f0f6ff !important; border-radius:5px; }
#nextVideoBox { margin-bottom: 15px; display: none; }
.assignment-section { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; border-radius: 5px; }
@media (max-width: 768px){
  .nav-links { display: none; flex-direction: column; width: 100%; background-color: #003366; position: absolute; top: 60px; left: 0; }
  .nav-links a { padding: 10px; border-top: 1px solid rgba(255,255,255,0.2); }
  .hamburger { display: flex; }
  .sidebar { height: auto; max-height: 300px; margin-bottom: 15px; border-right: none; }
}
</style>
</head>
<body>

<nav class="navbar">
  <div class="logo">
    <a href="home.html"><img src="TECHGP.png" alt="Logo"></a>
    TECHGP
  </div>
  <div class="hamburger" id="hamburger">
    <div></div><div></div><div></div>
  </div>
  <div class="nav-links" id="navLinks">
    <a href="home.html">Home</a>
    <a href="about.html">About</a>
    <a href="courses.php">Courses</a>
    <a href="contact.html">Contact</a>
    <div class="dropdown">
        <img src="profile.jpg" alt="Profile" class="profile-img" id="profileBtn">
        <div class="dropdown-content" id="dropdownMenu">
            <a href="profile.php">Profile</a>
            <a href="my_courses.php">My Courses</a>
            <a href="progress.php">Progress</a>
            <a href="#">Settings</a>
            <a href="../INTERFACE/interface.html">Logout</a>
        </div>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row flex-column-reverse flex-md-row">
    <div class="col-12 col-md-3 sidebar">
      <h4>📚 Course Content</h4>
      <?php if ($is_enrolled) { ?>
        <button class="btn btn-outline-success w-100 mb-3" disabled>✅ Enrolled</button>
      <?php } else { ?>
        <a href="enroll.php?course_id=<?php echo $course_id; ?>&user_id=<?php echo $user_id; ?>" class="btn btn-success w-100 mb-3">Enroll Now</a>
      <?php } ?>
      <div class="accordion" id="courseAccordion">
        <?php $i = 1; foreach ($course_structure as $module_id => $module) { ?>
          <div class="accordion-item">
            <h2 class="accordion-header" id="heading<?php echo $i; ?>">
              <button class="accordion-button <?php echo $i>1?'collapsed':''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $i; ?>">
                <input type="checkbox" class="module-checkbox" id="module-<?php echo $module_id; ?>" <?php echo in_array($module_id, $module_progress) ? 'checked' : ''; ?> disabled>
                <?php echo htmlspecialchars($module['module_title']); ?>
              </button>
            </h2>
            <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i==1?'show':''; ?>" data-bs-parent="#courseAccordion">
              <div class="accordion-body">
                <?php if(isset($module['lessons'])) { foreach($module['lessons'] as $lesson) { ?>
                  <div class="lesson-btn" id="lesson-row-<?php echo $lesson['lesson_id']; ?>" data-module-id="<?php echo $module_id; ?>">
                    <span onclick="playLesson(<?php echo $lesson['lesson_id']; ?>)"><?php echo htmlspecialchars($lesson['lesson_title']); ?></span>
                    <input type="checkbox" class="lesson-checkbox" id="lesson-<?php echo $lesson['lesson_id']; ?>" <?php echo in_array($lesson['lesson_id'], $lesson_progress) ? 'checked' : ''; ?> disabled>
                  </div>
                <?php }} ?>
              </div>
            </div>
          </div>
        <?php $i++; } ?>
      </div>
      
      <?php if ($is_enrolled && $all_lessons_complete && count($assignments) > 0) { ?>
        <div class="assignment-section mt-3">
          <h5>📝 Assignments</h5>
          <?php foreach($assignments as $assignment) { 
              $has_grade = isset($user_grades[$assignment['assesment_id']]);
              $grade_data = $has_grade ? $user_grades[$assignment['assesment_id']] : null;
              $stmt = $pdo->prepare("SELECT COUNT(*) FROM question WHERE assesment_id=?");
              $stmt->execute([$assignment['assesment_id']]);
              $total_questions = $stmt->fetchColumn();
              $percentage = $has_grade && $total_questions > 0 ? ($grade_data['score'] / $total_questions) * 100 : 0;
              $passed = $percentage >= 70;
          ?>
            <div class="mb-2">
              <strong><?php echo htmlspecialchars($assignment['title']); ?></strong><br>
              <?php if ($has_grade) { ?>
                Score: <?php echo $grade_data['score']; ?>/<?php echo $total_questions; ?> (<?php echo number_format($percentage, 1); ?>%)<br>
                <?php if ($passed) { ?>
                  <span class="badge bg-success">✅ Passed</span>
                  <a href="view_certificate.php?course_id=<?php echo $course_id; ?>" class="btn btn-sm btn-info mt-1">View Certificate</a>
                <?php } else { ?>
                  <span class="badge bg-danger">❌ Failed</span>
                  <a href="take_assignment.php?assesment_id=<?php echo $assignment['assesment_id']; ?>" class="btn btn-sm btn-warning mt-1">Retake</a>
                <?php } ?>
              <?php } else { ?>
                <a href="take_assignment.php?assesment_id=<?php echo $assignment['assesment_id']; ?>" class="btn btn-sm btn-primary mt-1">Take Assignment</a>
              <?php } ?>
            </div>
          <?php } ?>
        </div>
      <?php } elseif ($is_enrolled && !$all_lessons_complete) { ?>
        <div class="alert alert-info mt-3" style="font-size:12px;">
          Complete all lessons to unlock assignments
        </div>
      <?php } ?>
    </div>

    <div class="col-12 col-md-9 content">
      <h2><?php echo htmlspecialchars($course['course_title']); ?></h2>
      <div id="courseDescription"><?php echo nl2br(htmlspecialchars($course['course_description'])); ?></div>
      <div class="ratio ratio-16x9 mb-3">
        <div id="player"></div>
      </div>
      <div id="nextVideoBox">
        <button class="btn btn-primary" onclick="playNextLesson()">▶ Next Lesson</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("navLinks");
hamburger.addEventListener("click", () => {
  navLinks.style.display = navLinks.style.display === "flex" ? "none" : "flex";
});

const profileBtn = document.getElementById("profileBtn");
const dropdownMenu = document.getElementById("dropdownMenu");
profileBtn.addEventListener("click", (e) => {
  e.stopPropagation();
  dropdownMenu.classList.toggle("show");
});
document.addEventListener("click", () => dropdownMenu.classList.remove("show"));

let lessons = [];
<?php
foreach($course_structure as $moduleId => $module){
    if(isset($module['lessons'])) {
        foreach($module['lessons'] as $lesson){
            echo "lessons.push({module_id: $moduleId, lesson_id: ".$lesson['lesson_id'].", video_link: '".addslashes($lesson['video_link'])."'});\n";
        }
    }
}
?>
let currentIndex = 0;
let player;
let previousLessonRow = null;

function getYouTubeID(url){
    let match = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
    return match ? match[1] : null;
}

let tag = document.createElement('script');
tag.src = "https://www.youtube.com/iframe_api";
document.body.appendChild(tag);

function onYouTubeIframeAPIReady() {
    if(lessons.length > 0) {
        player = new YT.Player('player', {
            height: '390',
            width: '100%',
            videoId: getYouTubeID(lessons[currentIndex].video_link),
            events: { 'onStateChange': onPlayerStateChange }
        });
    }
}

function onPlayerStateChange(event){
    if(event.data === YT.PlayerState.ENDED){
        autoCompleteLesson();
        document.getElementById('nextVideoBox').style.display = 'block';
    }
}

function autoCompleteLesson() {
    let lesson = lessons[currentIndex];
    let lessonCheckbox = document.getElementById('lesson-' + lesson.lesson_id);
    
    if (!lessonCheckbox.checked) {
        lessonCheckbox.checked = true;
        saveProgress(lesson.lesson_id, lesson.module_id, 'lesson');
        checkModuleCompletion(lesson.module_id);
    }
}

function checkModuleCompletion(moduleId) {
    let moduleElement = document.querySelector('[data-module-id="' + moduleId + '"]');
    if (!moduleElement) return;
    
    let accordionBody = moduleElement.closest('.accordion-body');
    let allLessons = accordionBody.querySelectorAll('.lesson-checkbox');
    let allCompleted = true;
    
    allLessons.forEach(chk => {
        if (!chk.checked) allCompleted = false;
    });
    
    if (allCompleted) {
        let moduleCheckbox = document.getElementById('module-' + moduleId);
        if (moduleCheckbox && !moduleCheckbox.checked) {
            moduleCheckbox.checked = true;
            saveProgress(null, moduleId, 'module');
        }
    }
}

function loadLesson(index){
    currentIndex = index;
    let lesson = lessons[index];
    let videoId = getYouTubeID(lesson.video_link);
    if(player && videoId) player.loadVideoById(videoId);
    
    if(previousLessonRow) previousLessonRow.classList.remove('current-lesson');
    let currentRow = document.getElementById('lesson-row-' + lesson.lesson_id);
    if(currentRow) {
        currentRow.classList.add('current-lesson');
        previousLessonRow = currentRow;
    }
    document.getElementById('nextVideoBox').style.display = 'none';
}

function playLesson(lessonId) {
    let index = lessons.findIndex(l => l.lesson_id == lessonId);
    if(index >= 0) loadLesson(index);
}

function playNextLesson() {
    if(currentIndex < lessons.length - 1) {
        loadLesson(currentIndex + 1);
    }
}

function saveProgress(lessonId, moduleId, type) {
    let formData = new FormData();
    if(type === 'lesson') formData.append('lesson_id', lessonId);
    if(type === 'module') formData.append('module_id', moduleId);
    formData.append('type', type);
    
    fetch('save_progress.php', {
        method: 'POST',
        body: formData
    }).then(r => r.json()).then(data => {
        if(data.success) console.log('Progress saved');
    });
}
</script>

</body>
</html>
