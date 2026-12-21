<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "student");
$post = $controller->show();
$error = $controller->register($post);
$mine = $controller->myRegistration($post["id"]);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/student.css">
       <script src="../controllers/js/student.js" defer></script>
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="student_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="student_Dashboard.php">Dashboard</a>
            <a class="link current" href="student_Browse.php">Browse</a>
            <a class="link" href="student_People.php">People</a>
            <a class="link" href="student_Registrations.php">My Registrations</a>
            <a class="link" href="student_Connections.php">Connections</a>
            <a class="link" href="student_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">

            <p>
                <a href="student_Browse.php">&larr; Back to browse</a>
            </p>

            <div class="card left">
                <?= tag($post["type"]) ?>
                <h1><?= e($post["title"]) ?></h1>
                <p class="gray small">Posted by <a href="student_UserProfile.php?id=<?= $post["user_id"] ?>"><?= e($post["author"]) ?></a> on <?= showDate($post["created_at"]) ?></p>
                <p><?= nl2br(e($post["body"])) ?></p>
            </div>

            <div class="card right">
                <h3>Event details</h3>
                <p>
                    <b>Date:</b> <?= showDate($post["date"], "j M Y, g:i A") ?>
                    <br>
                    <b>Place:</b> <?= e($post["place"]) ?>
                    <br>
                    <b>Seats:</b> <?= $post["taken"] ?> of <?= $post["seats"] ?? "unlimited" ?> taken
                </p>

                <?php if ($mine): ?>
                <p>Your registration: <?= tag($mine["status"]) ?></p>
                <?php else: ?>
                <form action="" method="post" onsubmit="return confirmRegister()">

                    <label for="note">Message to organizer (optional):</label>
                    <br>
                    <input type="text" id="note" name="note">
                    <br><br>
                    <p class="red"><?= e($error) ?></p>
                    <input class="btn btn-full" type="submit" value="Register">
                </form>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally
    </div>

</body>

</html>
