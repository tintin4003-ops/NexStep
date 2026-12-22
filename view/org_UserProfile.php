<?php
require "../controllers/UserController.php";
$controller = new UserController($pdo, "org");
$user = $controller->show();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/org.css">
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="org_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="org_Dashboard.php">Dashboard</a>
            <a class="link" href="org_VolunteerForm.php">Post Volunteer</a>
            <a class="link " href="org_ManageEvents.php">Manage Events</a>
            <a class="link current" href="org_StudentList.php">Student Profiles</a>
            <a class="link" href="org_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">

            <p><a href="org_StudentList.php">&larr; Back to student profiles</a></p>

            <div class="card left">
                <span class="avatar"><?= e(substr($user["name"], 0, 1)) ?></span>
                <div class="profile-text">
                    <h1><?= e($user["name"]) ?></h1>
                    <span class="tag"><?= ucfirst($user["role"]) ?></span>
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
                    <b>University:</b> <?= e($user["univ"]) ?><br>
                    <b>Location:</b> <?= e($user["loc"]) ?><br>
                    <b>Email:</b> <?= e($user["email"]) ?><br>
                    <b>Joined:</b> <?= showDate($user["created_at"]) ?>
                </p>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally
    </div>

</body>

</html>
