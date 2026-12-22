<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "mentor");
$controller->postButtons("mntr_MyPosts.php");
$posts = $controller->myPosts();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Posts - NexStep</title>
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

            
        <div class="page-title">
                <h1>My Posts</h1>
                <a class="btn" href="mntr_workshop.php">+ Workshop</a>
                <a class="btn btn-outline" href="mntr_material.php">+ Material</a>
                <a class="btn btn-outline" href="mntr_job.php">+ Job</a>
                <a class="btn btn-outline" href="mntr_tip.php">+ Tip</a>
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
                    <td><a href="mntr_PostDetail.php?id=<?= $p["id"] ?>"><?= e($p["title"]) ?></a></td>
                    <td><?= e($p["type"]) ?></td>
                    <td><?= showDate($p["date"]) ?></td>
                    <td><?= $p["taken"] ?> <?php if ($p["pending"]) echo "<span class='tag tag-yellow'>" . $p["pending"] . " new</span>"; ?></td>
                    <td><a class="btn btn-outline btn-small" href="<?= editPage($p) ?>">Edit</a> <?= button("delete_post", $p["id"], "Delete", "btn-red btn-small", "Delete this post?") ?></td>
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
