<?php
require "../controllers/UserController.php";
require "../controllers/PostController.php";
$controller = new UserController($pdo, "admin");
$controller->adminButtons();
$user = $controller->show();
$posts = (new PostController($pdo))->postsOf($user["id"]);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        User Profile - NexStep
    </title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/admin.css">
       <script src="../controllers/js/admin.js" defer></script>
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="admin_Dashboard.php"> 
                <span class="logo-box">N</span>NexStep
            </a>
            <a class="link" href="admin_Dashboard.php">Dashboard</a>
            <a class="link current" href="admin_Users.php">Manage Users</a>
            <a class="link" href="admin_Posts.php">Manage Posts</a>
            <a class="link" href="admin_Warnings.php">Issue Warnings</a>
            <a class="link" href="admin_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">

            <p>
                <a href="admin_Users.php">&larr; Back to manage users</a>
            </p>

            <div class="card left">
                <span class="avatar"><?= e(substr($user["name"], 0, 1)) ?></span>
                <div class="profile-text">
                    <h1><?= e($user["name"]) ?></h1>
                    <span class="tag tag-purple"><?= ucfirst($user["role"]) ?></span>
                    <?= tag($user["status"]) ?>
                </div>

                <h3>About</h3>
                <p><?= nl2br(e($user["bio"])) ?></p>

                <h3>Skills</h3>
                <p>
                    <?php foreach (array_filter(explode(",", $user["skills"])) as $skill): ?>
                    <span class="tag"><?= e(trim($skill)) ?></span>
                    <?php endforeach; ?>
                </p>
            </div>

            <div class="card right">
                <p>
                    <b>Email:</b> <?= e($user["email"]) ?><br>
                    <b>University / Organization:</b> <?= e($user["univ"]) ?><br>
                    <b>Posts:</b> <?= count($posts) ?><br>
                    <b>Warnings:</b> <?= count($controller->myWarnings($user["id"])) ?><br>
                    <b>Joined:</b> <?= showDate($user["created_at"]) ?>
                </p>
                <?php if ($user["role"] != "admin"): ?>
                <a class="btn btn-outline btn-full" href="admin_Warnings.php?user=<?= $user["id"] ?>">Issue warning</a>
                <br>
                <?php if ($user["status"] == "Active"): ?>
                <?= button("suspend", $user["id"], "Suspend", "btn-outline btn-full", "Suspend this user?") ?>
                <?php else: ?>
                <?= button("activate", $user["id"], "Activate", "btn-outline btn-full") ?>
                <?php endif; ?>
                <br>
                <?= button("delete_user", $user["id"], "Delete user", "btn-red btn-full", "Delete this user and all their data?") ?>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally
    </div>

</body>

</html>
