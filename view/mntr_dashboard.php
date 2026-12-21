<?php
require "../controllers/UserController.php";
require "../controllers/PostController.php";
$users = new UserController($pdo, "mentor");
$controller = new PostController($pdo, "mentor");
$users->connectionButtons();
$requests = $users->requests();
$warnings = $users->myWarnings();
$allPosts = $controller->myPosts();
$posts = array_slice($allPosts, 0, 3);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentor Dashboard - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mentor.css">
  
</head>
<body>
    <div class="navbar">
     <div class="container">
            <a class="logo" href="mntr_dashboard.php"><span class="logo-box">N</span>NexStep</a>
          <a class="link current" href="mntr_dashboard.php">Dashboard</a>
         <a class="link" href="mntr_workshop.php">Host Workshop</a>
            <a class="link" href="mntr_material.php">Upload Material</a>
         <a class="link" href="mntr_job.php">Internship/Job</a>
            <a class="link" href="mntr_tip.php">Career Tips</a>
            <a class="link" href="mntr_MyPosts.php">My Posts</a>
          <a class="link" href="mntr_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">

            <div class="page-title">
                <h1>Welcome, <?= e($_SESSION["name"]) ?></h1>
            </div>
            <?php foreach ($warnings as $w): ?>
            <div class="alert-warning"><b>Warning from admin (<?= showDate($w["created_at"]) ?>):</b> <?= e($w["message"]) ?></div>
            <?php endforeach; ?>
            <div class="card col-4">
                <div class="number"><?= count($allPosts) ?></div>
                My posts            </div>
            <div class="card col-4">
                <div class="number"><?= array_sum(array_column($allPosts, "taken")) ?></div>
                Workshop registrations            </div>
            <div class="card col-4">
                <div class="number"><?= count($users->connections()) ?></div>
                Connections            </div>
            <div class="card col-4">
                <div class="number"><?= count($requests) ?></div>
                Connection requests            </div>

            <br>
            <h2>Quick actions</h2>
            <div class="card col-4"><h3>Host a workshop</h3><a class="btn btn-small" href="mntr_workshop.php">Create</a></div>
            <div class="card col-4"><h3>Upload learning material</h3><a class="btn btn-small" href="mntr_material.php">Upload</a></div>
            <div class="card col-4"><h3>Recommend internship / job</h3><a class="btn btn-small" href="mntr_job.php">Post</a></div>
            <div class="card col-4"><h3>Career tips / learning path</h3><a class="btn btn-small" href="mntr_tip.php">Publish</a></div>

            <br>
            <h2>My latest posts</h2>
            <?php foreach ($posts as $p): ?>
            <div class="card col-3">
                <?= tag($p["type"]) ?>
                <h3><a href="mntr_PostDetail.php?id=<?= $p["id"] ?>"><?= e($p["title"]) ?></a></h3>
                <p class="gray small"><?= e($p["body"]) ?></p>
                <p class="small">By <?= e($p["author"]) ?><?php if ($p["date"]) echo "<br>Date: " . showDate($p["date"]); ?></p>
                <a class="btn btn-outline btn-small" href="mntr_PostDetail.php?id=<?= $p["id"] ?>">View</a>
            </div>
            <?php endforeach; ?>

            <?php if ($requests): ?>
            <h2>Connection requests</h2>
            <table class="data-table">
                <?php foreach ($requests as $u): ?>
                <tr>
                    <td>
                        <b><?= e($u["name"]) ?></b>
                        <br>
                        <span class="gray small"><?= e($u["skills"]) ?></span>
                    </td>
                    <td>
                        <?= button("accept", $u["connection_id"], "Accept") ?>
                        <?= button("remove", $u["connection_id"], "Decline", "btn-red btn-small") ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php endif; ?>
        </div>

    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally
    </div>

</body>

</html>
