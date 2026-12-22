<?php
require "../controllers/UserController.php";
require "../controllers/PostController.php";
$users = new UserController($pdo, "org");
$controller = new PostController($pdo, "org");
$warnings = $users->myWarnings();
$allPosts = $controller->myPosts();
$posts = array_slice($allPosts, 0, 3);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/org.css">
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="org_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link current" href="org_Dashboard.php">Dashboard</a>
            <a class="link" href="org_VolunteerForm.php">Post Volunteer</a>
            <a class="link " href="org_ManageEvents.php">Manage Events</a>
            <a class="link" href="org_StudentList.php">Student Profiles</a>
            <a class="link" href="org_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">
            <div class="page-title">
                <h1>Welcome, <?= e($_SESSION["name"]) ?></h1>
                <a class="btn" href="org_VolunteerForm.php">+ Post Volunteer Opportunity</a>
            </div>

            <?php foreach ($warnings as $w): ?>
            <div class="alert-warning"><b>Warning from admin (<?= showDate($w["created_at"]) ?>):</b> <?= e($w["message"]) ?></div>
            <?php endforeach; ?>
            <div class="card col-4">
                <div class="number"><?= count($allPosts) ?></div> My events  </div>
            <div class="card col-4">
                <div class="number"><?= $controller->total($allPosts, "taken") ?></div>  Registrations </div>
            <div class="card col-4">
                <div class="number"><?= $controller->total($allPosts, "pending") ?></div> Waiting for approval </div>
            <div class="card col-4">
                <div class="number"><?= count($users->people("student")) ?></div> Student profiles</div>
            <br>

            <h2>My latest posts</h2>
            <?php foreach ($posts as $p): ?>
            <div class="card col-3">
                <?= tag($p["type"]) ?>
                <h3><a href="org_EventDetail.php?id=<?= $p["id"] ?>"><?= e($p["title"]) ?></a></h3>
                <p class="gray small"><?= e($p["body"]) ?></p>
                <p class="small">By <?= e($p["author"]) ?><?php if ($p["date"]) echo "<br>Date: " . showDate($p["date"]); ?></p>
                <a class="btn btn-outline btn-small" href="org_EventDetail.php?id=<?= $p["id"] ?>">View</a>
            </div>
            <?php endforeach; ?>

        </div>
    </div>

    <div class="footer"> NexStep - Connecting Students with Skills, Mentors and Opportunities Globally </div>

</body>
</html>
