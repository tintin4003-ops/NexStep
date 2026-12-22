<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "admin");
$controller->postButtons("admin_Posts.php");
$posts = $controller->allPosts();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Manage Posts - NexStep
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
            <a class="link" href="admin_Users.php">Manage Users</a>
            <a class="link current" href="admin_Posts.php">Manage Posts</a>
            <a class="link" href="admin_Warnings.php">Issue Warnings</a>
            <a class="link" href="admin_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

  
    <div class="main">
        <div class="container">

            <div class="page-title">
                <h1>
                    Manage All Posts
                </h1>
                
            </div>

            <table class="data-table">
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Posted by</th>
                    <th>Status</th>
                    <th></th>
                </tr>
                <?php foreach ($posts as $p): ?>
                <tr>
                    <td><a href="admin_PostDetail.php?id=<?= $p["id"] ?>"><?= e($p["title"]) ?></a></td>
                    <td><?= e($p["type"]) ?></td>
                    <td><?= e($p["author"]) ?></td>
                    <td><?= tag($p["status"]) ?></td>
                    <td>
                        <?php if ($p["status"] == "Visible"): ?>
                        <?= button("hide", $p["id"], "Hide", "btn-outline btn-small", "Hide this post?") ?>
                        <?php else: ?>
                        <?= button("unhide", $p["id"], "Show", "btn-outline btn-small") ?>
                        <?php endif; ?>
                        <?= button("delete_post", $p["id"], "Delete", "btn-red btn-small", "Delete this post?") ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally 
    </div>

</body>

</html>
