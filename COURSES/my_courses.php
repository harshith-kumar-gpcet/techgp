<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../INTERFACE/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "
    SELECT c.course_id, c.course_title, c.course_description, e.enroll_date, e.state
    FROM enrollment e
    JOIN courses c ON e.course_id = c.course_id
    WHERE e.user_id = ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Courses</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
    <style>
        body { background-color: #f8f9fa; }
        .card {
            border-radius: 10px;
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="navbar">
    <div class="logo">
      <a href="home.html">
        <img src="TECHGP.png" alt="TECHGP Logo">
      </a>
      TECHGP
    </div>
    <div class="nav-links">
      <a href="home.html">Home</a>
      <a href="about.html">About</a>
      <a href="courses.php">Courses</a>
      <a href="contact.html">Contact</a>

      <div class="dropdown">
        <button class="dropbtn" id="profileBtn">
          <img src="profile.jpg" alt="Profile Logo">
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
    <h2 class="mb-4 text-center">📚 My Courses</h2>
    <div class="row">
        <?php if (count($courses) > 0) { ?>
            <?php foreach($courses as $row) { ?>
                <div class="col-md-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['course_title']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars(substr($row['course_description'], 0, 120)) . "..."; ?></p>
                            <p><small>Enrolled on: <strong><?php echo htmlspecialchars($row['enroll_date']); ?></strong></small></p>
                            <p><small>Status: <span class="badge bg-info text-dark"><?php echo ucfirst(htmlspecialchars($row['state'])); ?></span></small></p>
                            <a href="course_details.php?id=<?php echo $row['course_id']; ?>" class="btn btn-primary w-100">Continue Learning</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12 text-center">
                <p class="text-muted">⚠️ You haven't enrolled in any courses yet.</p>
                <a href="courses.php" class="btn btn-success">Browse Courses</a>
            </div>
        <?php } ?>
    </div>
</div>
 <script>
    const profileBtn = document.getElementById("profileBtn");
    const dropdownMenu = document.getElementById("dropdownMenu");
    profileBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      dropdownMenu.classList.toggle("show");
    });
    document.addEventListener("click", () => {
      dropdownMenu.classList.remove("show");
    });
  </script>

</body>
</html>
