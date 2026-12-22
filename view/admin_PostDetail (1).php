<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "admin");
$controller->postButtons("admin_Posts.php");
$post = $controller->show();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Post Details - NexStep
    </title>
    
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/admin.css">
        <script src="../controllers/js/admin.js" defer></script>
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="admin_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="admin_Dashboard.php">Dashboard</a>
            <a class="link" href="admin_Users.php">Manage Users</a>
            <a class="link current" href="admin_Posts.php">Manage Posts</a>
            <a class="link" href="admin_Warnings.php">Issue Warnings</a>
            <a class="link" href="admin_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">

            <p>
                <a href="admin_Posts.php">&larr; Back to manage posts</a>
            </p>

            <div class="card left">
                <?= tag($post["type"]) ?>
                <h1><?= e($post["title"]) ?></h1>
                <p class="gray small">Posted by <a href="admin_UserProfile.php?id=<?= $post["user_id"] ?>"><?= e($post["author"]) ?></a> on <?= showDate($post["created_at"]) ?></p>
                <p><?= nl2br(e($post["body"])) ?></p>
            </div>

            <div class="card right">
                <p>
                    <b>Status:</b> <?= tag($post["status"]) ?>
                    <br>
                    <b>Registrations:</b> <?= $post["taken"] ?>
                </p>
                <?php if ($post["status"] == "Visible"): ?>
                <?= button("hide", $post["id"], "Hide post", "btn-outline btn-full", "Hide this post?") ?>
                <?php else: ?>
                <?= button("unhide", $post["id"], "Show post", "btn-outline btn-full") ?>
                <?php endif; ?>
                <br>
                <a class="btn btn-outline btn-full" href="admin_Warnings.php?user=<?= $post["user_id"] ?>">Warn author</a>
                <br>
                <?= button("delete_post", $post["id"], "Delete post", "btn-red btn-full", "Delete this post?") ?>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally
    </div>

</body>

</html>
