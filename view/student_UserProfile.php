<?php
require "../controllers/UserController.php";
require "../controllers/PostController.php";
$controller = new UserController($pdo, "student");
$controller->connectionButtons();
$user = $controller->show();
$posts = (new PostController($pdo))->postsOf($user["id"]);
$connection = $controller->isConnected($user["id"]);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/student.css">
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="student_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="student_Dashboard.php">Dashboard</a>
            <a class="link" href="student_Browse.php">Browse</a>
            <a class="link current" href="student_People.php">People</a>
            <a class="link" href="student_Registrations.php">My Registrations</a>
            <a class="link" href="student_Connections.php">Connections</a>
            <a class="link" href="student_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">

            <p><a href="student_People.php">&larr; Back to people</a></p>

            <div class="card left">
                <span class="avatar"><?= e(substr($user["name"], 0, 1)) ?></span>
                <div class="profile-text">
                    <h1><?= e($user["name"]) ?></h1>
                    <span class="tag tag-purple"><?= ucfirst($user["role"]) ?></span>
                </div>

                <h3>About</h3>
                <p><?= nl2br(e($user["bio"])) ?></p>

                <h3>Skills</h3>
                <p>
                    <?php foreach (array_filter(explode(",", $user["skills"])) as $skill): ?>
                    <span class="tag"><?= e(trim($skill)) ?></span>
                    <?php endforeach; ?>
                </p>

                <h3>Recent posts</h3>
                <p>
                    <?php foreach ($posts as $p): if ($p["status"] == "Hidden") continue; ?>
                    <a href="<?= detailPage($p) ?>"><?= e($p["title"]) ?></a> <span class="gray small">(<?= e($p["type"]) ?>)</span><br>
                    <?php endforeach; ?>
                </p>
            </div>

            <div class="card right">
                <p>
                    <b>University / Organization:</b> <?= e($user["univ"]) ?>
                    <br>
                    <b>Location:</b> <?= e($user["loc"]) ?>
                    <br>
                    <b>Joined:</b> <?= showDate($user["created_at"]) ?>
                </p>
                <?php if ($connection): ?>
                <p>Connection: <?= $connection["status"] ?></p>
                <?php elseif ($user["role"] != "org" && $user["id"] != $_SESSION["user_id"]): ?>
                <?= button("connect", $user["id"], "Connect", "btn-full") ?>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally
    </div>

</body>

</html>
