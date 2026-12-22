<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "mentor");
$controller->postButtons("mntr_MyPosts.php");
$post = $controller->show();
$registrations = $controller->registrationsOf($post["id"]);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Details - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mentor.css">
    
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="mntr_dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="mntr_dashboard.php">Dashboard</a>
            <a class="link" href="mntr_workshop.php">Host Workshop</a>
            <a class="link" href="mntr_material.php">Upload Material</a>
            <a class="link" href="mntr_job.php">Internship/Job</a>
            <a class="link" href="mntr_tip.php">Career Tips</a>
            <a class="link current" href="mntr_MyPosts.php">My Posts</a>
            <a class="link" href="mntr_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">

             <p><a href="mntr_MyPosts.php">&larr; Back to my posts</a></p>
 
            <div class="card left">
                 <?= tag($post["type"]) ?>
                <h1><?= e($post["title"]) ?></h1>
                <p class="gray small">Posted by you on <?= showDate($post["created_at"]) ?></p>
                 <p><?= nl2br(e($post["body"])) ?></p>
            </div>
 
            <div class="card right">
                 <p>
                    <b>Date:</b> <?= showDate($post["date"], "j M Y, g:i A") ?><br>
                    <b>Place:</b> <?= e($post["place"]) ?><br>
                    <b>Seats:</b> <?= $post["taken"] ?> of <?= $post["seats"] ?? "unlimited" ?> taken
                </p>
                 <a class="btn btn-full" href="<?= editPage($post) ?>">Edit post</a>
                 <br>
                <?= button("delete_post", $post["id"], "Delete post", "btn-red btn-full", "Delete this post?") ?>
            </div>

           
             <h2>Registered students</h2>
              <table class="data-table">
                      <tr>
                    <th>Student</th>
                     <th>Status</th>
                     <th></th>
                    </tr>
                <?php foreach ($registrations as $r): ?>
                <tr>
                    <td><?= e($r["name"]) ?></td>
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

    <script src="../controllers/js/mntr.js"></script>

</body>

</html>
