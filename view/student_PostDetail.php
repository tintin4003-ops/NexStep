<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "student");
$controller->postButtons("student_Browse.php");
$post = $controller->show();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Details - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/student.css">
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

            <p><a href="student_Browse.php">&larr; Back to browse</a></p>

       
            <div class="card left">
                <?= tag($post["type"]) ?>
                <h1><?= e($post["title"]) ?></h1>
                <p class="gray small">Posted by <a href="student_UserProfile.php?id=<?= $post["user_id"] ?>"><?= e($post["author"]) ?></a> on <?= showDate($post["created_at"]) ?></p>
                <p><?= nl2br(e($post["body"])) ?></p>
            </div>

            <div class="card right">
                <h3>Details</h3>
                <p>
                    <?php if ($post["category"]) echo "<b>Category:</b> " . e($post["category"]) . "<br>"; ?>
                    <?php if ($post["company"]) echo "<b>Company:</b> " . e($post["company"]) . "<br>"; ?>
                    <b>Posted:</b> <?= showDate($post["created_at"]) ?>
                </p>
                <?php if ($post["file"]): ?>
                <a class="btn btn-full" href="../uploads/<?= e($post["file"]) ?>" download>Download file</a>
                <?php endif; ?>
                <?php if ($post["link"]): ?>
                <a class="btn btn-full" href="<?= e($post["link"]) ?>" target="_blank">Apply / open link</a>
                <?php endif; ?>
                <?php if ($post["user_id"] == $_SESSION["user_id"]) echo button("delete_post", $post["id"], "Delete my post", "btn-red btn-full", "Delete this post?"); ?>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally
    </div>

</body>

</html>
