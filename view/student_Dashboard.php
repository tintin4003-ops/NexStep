<?php
require "../controllers/UserController.php";
require "../controllers/PostController.php";
$users = new UserController($pdo, "student");
$controller = new PostController($pdo, "student");
$registrations = $controller->myRegistrations();
$posts = $controller->latest();
$warnings = $users->myWarnings();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/student.css">
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="student_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link current" href="student_Dashboard.php">Dashboard</a>
            <a class="link" href="student_Browse.php">Browse</a>
            <a class="link" href="student_People.php">People</a>
            <a class="link" href="student_Registrations.php">My Registrations</a>
            <a class="link" href="student_Connections.php">Connections</a>
            <a class="link" href="student_Profile.php">Profile</a>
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
                <div class="number"><?= count($registrations) ?></div>
                My registrations            </div>
            <div class="card col-4">
                <div class="number"><?= $controller->countStatus($registrations, "Approved") ?></div>
                Approved            </div>
            <div class="card col-4">
                <div class="number"><?= count($users->connections()) ?></div>
                Connections            </div>
            <div class="card col-4">
                <div class="number"><?= count($users->requests()) ?></div>
                Connection requests            </div>
            <br>

            <h2>Latest opportunities</h2>

            <?php foreach ($posts as $p): ?>
            <div class="card col-3">
                <?= tag($p["type"]) ?>
                <h3><a href="<?= detailPage($p) ?>"><?= e($p["title"]) ?></a></h3>
                <p class="gray small"><?= e($p["body"]) ?></p>
                <p class="small">By <?= e($p["author"]) ?><?php if ($p["date"]) echo "<br>Date: " . showDate($p["date"]); ?></p>
                <a class="btn btn-outline btn-small" href="<?= detailPage($p) ?>">View</a>
            </div>
            <?php endforeach; ?>

        </div>
    </div>

    <div class="footer">  NexStep - Connecting Students with Skills, Mentors and Opportunities Globally </div>

</body>
</html>
