<?php
require "../controllers/UserController.php";
require "../controllers/PostController.php";
$controller = new UserController($pdo, "admin");
$people = $controller->people("");
$students = $controller->people("student");
$posts = (new PostController($pdo))->allPosts();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/admin.css">
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="admin_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link current" href="admin_Dashboard.php">Dashboard</a>
            <a class="link" href="admin_Users.php">Manage Users</a>
            <a class="link" href="admin_Posts.php">Manage Posts</a>
            <a class="link" href="admin_Warnings.php">Issue Warnings</a>
            <a class="link" href="admin_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">
            <div class="page-title">
                <h1>
                    Admin Dashboard
                </h1>
            </div>

            <div class="card col-4">
                <div class="number"><?= count($people) ?></div>
                Total users
            </div>
            <div class="card col-4">
                <div class="number"><?= count($students) ?></div>
                Students
            </div>
            <div class="card col-4">
                <div class="number"><?= count($people) - count($students) ?></div>
                NGOs / Mentors
            </div>
            <div class="card col-4">
                <div class="number"><?= count($posts) ?></div>
                Posts
            </div>
            <br>

            <div class="card col-3">
                <h3>
                    Manage Users
                </h3>
                <p class="gray small">View, suspend or delete users.</p>
                <a class="btn btn-small" href="admin_Users.php">Open</a>
            </div>

            <div class="card col-3">
                <h3>
                    Manage All Posts
                </h3>
                <p class="gray small">Hide or delete any post.</p>
                <a class="btn btn-small" href="admin_Posts.php">Open</a>
            </div>

            <div class="card col-3">
                <h3>
                    Issue Warnings
                </h3>
                <p class="gray small">Send a warning to a user.</p>
                <a class="btn btn-small" href="admin_Warnings.php">Open</a>
            </div>

        </div>
    </div>

    <div class="footer"> NexStep - Connecting Students with Skills, Mentors and Opportunities Globally </div>

</body>
</html>
