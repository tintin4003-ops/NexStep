<?php
require "../controllers/UserController.php";
$controller = new UserController($pdo, "admin");
$error = $controller->sendWarning();
$warnings = $controller->allWarnings();
$people = $controller->people("");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Issue Warnings - NexStep
    </title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/admin.css">
       <script src="../controllers/js/admin.js" defer></script>
    
</head>

<body>

  
    <div class="navbar">
        <div class="container">
            <a class="logo" href="admin_Dashboard.php">
                <span class="logo-box">N</span>NexStep
            </a>
            <a class="link" href="admin_Dashboard.php">Dashboard</a>
            <a class="link" href="admin_Users.php">Manage Users</a>
            <a class="link" href="admin_Posts.php">Manage Posts</a>
            <a class="link current" href="admin_Warnings.php">Issue Warnings</a>
            <a class="link" href="admin_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

  
    <div class="main">
        <div class="container">

            <div class="page-title">
                <h1>
                    Issue Warnings
                </h1>
                
            </div>

            <div class="card left">
                <h2>Warnings sent</h2>
                <?php foreach ($warnings as $w): ?>
                <p><b><?= e($w["name"]) ?></b> <span class="gray small">- <?= showDate($w["created_at"]) ?></span>
                    <br>
                   <?= e($w["message"]) ?> <?= button("delete_warning", $w["id"], "Remove", "btn-red btn-small", "Remove this warning?") ?></p>
                <?php endforeach; ?>
            </div>

            <div class="card right">
                <h2>New warning</h2>
                <form action="" method="post" novalidate onsubmit="return validateWarning()">

                    <label for="user">User:</label><br>
                    <select id="user" name="user" required>
                        <option value="">Select user...</option>
                        <?php foreach ($people as $u): ?>
                        <option value="<?= $u["id"] ?>" <?php if (old("user", $_GET["user"] ?? "") == $u["id"]) echo "selected"; ?>><?= e($u["name"]) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <br>
                    <br>

                    <label for="message">Message:</label>
                    <br>
                    <textarea id="message" name="message" required><?= old("message") ?></textarea>
                    <br>
                    <br>
                       <p id="error" class="red"><?= e($error) ?></p>
                    <input class="btn btn-full" type="submit" value="Send warning">
                </form>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally 
    </div>

</body>

</html>
