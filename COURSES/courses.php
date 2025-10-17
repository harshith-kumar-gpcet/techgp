<?php
include 'db_connect.php';

$stmt = $pdo->query("SELECT course_id, course_title, course_description FROM courses WHERE is_published = 1");
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
</head>
<body class="bg-light">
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
    <h2 class="mb-4 text-center">Available Courses</h2>
    <div class="row">
        <?php foreach($courses as $row) { ?>
            <div class="col-md-4">
                <div class="card shadow-lg mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['course_title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($row['course_description'], 0, 100)) . "..."; ?></p>
                        <a href="course_details.php?id=<?php echo $row['course_id']; ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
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
