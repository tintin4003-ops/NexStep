<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "org");
$controller->postButtons("org_ManageEvents.php");
$posts = $controller->myPosts();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events - NexStep</title>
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
            <a class="link current" href="org_ManageEvents.php">Manage Events</a>
            <a class="link" href="org_StudentList.php">Student Profiles</a>
            <a class="link" href="org_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

   
    <div class="main">
        <div class="container">

            <div class="page-title">
                <h1>Manage Events</h1>
                <a class="btn" href="org_VolunteerForm.php">+ New</a>
            </div>

            <table class="data-table">
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Registrations</th>
                    <th></th>
                </tr>
                <?php foreach ($posts as $p): ?>
                <tr>
                    <td><a href="org_EventDetail.php?id=<?= $p["id"] ?>"><?= e($p["title"]) ?></a></td>
                    <td><?= e($p["type"]) ?></td>
                    <td><?= showDate($p["date"]) ?></td>
                    <td><?= $p["taken"] ?> <?php if ($p["pending"]) echo "<span class='tag tag-yellow'>" . $p["pending"] . " new</span>"; ?></td>
                    <td><a class="btn btn-outline btn-small" href="<?= editPage($p) ?>">Edit</a> <?= button("delete_post", $p["id"], "Delete", "btn-red btn-small", "Delete this event?") ?></td>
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
