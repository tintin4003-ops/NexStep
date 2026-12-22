<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "org");
$controller->postButtons("org_ManageEvents.php");
$post = $controller->show();
$registrations = $controller->registrationsOf($post["id"]);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registrations - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/org.css">
       <script src="../controllers/js/org.js" defer></script>
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="org_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="org_Dashboard.php">Dashboard</a>
            <a class="link" href="org_VolunteerForm.php">Post Volunteer</a>
            <a class="link " href="org_ManageEvents.php">Manage Events</a>
            <a class="link" href="org_StudentList.php">Student Profiles</a>
            <a class="link" href="org_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">

            <p><a href="org_ManageEvents.php">&larr; Back to manage events</a></p>

            <div class="card left">
                <?= tag($post["type"]) ?>
                <h1><?= e($post["title"]) ?></h1>
                <p><?= nl2br(e($post["body"])) ?></p>
            </div>

            <div class="card right">
                <p>
                    <b>Date:</b> <?= showDate($post["date"], "j M Y, g:i A") ?><br>
                    <b>Place:</b> <?= e($post["place"]) ?><br>
                    <b>Seats:</b> <?= $post["taken"] ?> of <?= $post["seats"] ?? "unlimited" ?> taken
                </p>
                 <a class="btn btn-full" href="<?= editPage($post) ?>">Edit event</a>
                    <br>
                 <?= button("delete_post", $post["id"], "Delete event", "btn-red btn-full", "Delete this event?") ?>
            </div>

            <h2>Registered students</h2>
            <table class="data-table">
                <tr>
                    <th>Student</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th></th>
                </tr>
                <?php foreach ($registrations as $r): ?>
                <tr>
                    <td><a href="org_UserProfile.php?id=<?= $r["student_id"] ?>"><?= e($r["name"]) ?></a></td>
                    <td class="gray small"><?= e($r["note"]) ?></td>
                    <td id="status<?= $r["id"] ?>"><?= tag($r["status"]) ?></td>
                    <td><a class="btn btn-small" href="#" onclick="setStatus(<?= $r["id"] ?>, 'Approved'); return false;">Approve</a> <a class="btn btn-red btn-small" href="#" onclick="setStatus(<?= $r["id"] ?>, 'Rejected'); return false;">Reject</a></td>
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
