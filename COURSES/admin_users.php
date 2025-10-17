<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../INTERFACE/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_instructor'])) {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("INSERT INTO user (fullname, email, password, username, phone, role) VALUES (?, ?, ?, ?, ?, 'instructor')");
    $stmt->execute([$fullname, $email, $password, $username, $phone]);
    header("Location: admin_users.php?msg=Instructor added successfully");
    exit;
}

$users = $pdo->query("SELECT * FROM user ORDER BY role, user_id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - TECHGP Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="navbar">
        <div class="logo"><a href="admin_dashboard.php"><img src="TECHGP.png"></a>TECHGP Admin</div>
        <div class="nav-links"><a href="admin_dashboard.php">Dashboard</a><a href="admin_users.php">Users</a><a href="../INTERFACE/interface.html">Logout</a></div>
    </div>

    <div class="container mt-5">
        <h2>👥 Manage Users</h2>
        
        <div class="card mt-4 mb-4">
            <div class="card-body">
                <h5>Add New Instructor</h5>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-3"><input type="text" name="fullname" class="form-control" placeholder="Full Name" required></div>
                        <div class="col-md-2"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
                        <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                        <div class="col-md-2"><input type="text" name="phone" class="form-control" placeholder="Phone" required></div>
                        <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
                    </div>
                    <button type="submit" name="add_instructor" class="btn btn-success mt-3">Add Instructor</button>
                </form>
            </div>
        </div>

        <table class="table table-striped">
            <thead>
                <tr><th>ID</th><th>Full Name</th><th>Username</th><th>Email</th><th>Role</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($users as $user) { ?>
                <tr>
                    <td><?php echo $user['user_id']; ?></td>
                    <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td>
                        <?php if($user['role']=='admin') echo '🔑 Admin'; elseif($user['role']=='instructor') echo '👨‍🏫 Instructor'; else echo '👨‍🎓 Student'; ?>
                    </td>
                    <td>
                        <?php if($user['role'] != 'admin') { ?>
                            <a href="admin_user_delete.php?id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete user?')">Delete</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
