<?php
require "../controllers/UserController.php";
$controller = new UserController($pdo, "student");
$controller->connectionButtons();
$connections = $controller->connections();
$requests = $controller->requests();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connections - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/student.css">
   
</head>

<body>

    <div class="navbar">

        <div class="container">
            <a class="logo" href="student_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="student_Dashboard.php">Dashboard</a>
            <a class="link" href="student_Browse.php">Browse</a>
            <a class="link" href="student_People.php">People</a>
            <a class="link" href="student_Registrations.php">My Registrations</a>
            <a class="link current" href="student_Connections.php">Connections</a>
            <a class="link" href="student_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>

        </div>
    </div>

    
    <div class="main">

        <div class="container">

            <div class="page-title">
                <h1>My Connections</h1>
                
            </div>

            <div class="left">
            <h2>Connected (<?= count($connections) ?>)</h2>

            <table class="data-table">
                <?php foreach ($connections as $u): ?>
                <tr>
                    <td>
                        <a href="student_UserProfile.php?id=<?= $u["id"] ?>"><?= e($u["name"]) ?></a>
                        <br>
                        <span class="gray small"><?= e($u["skills"]) ?></span>
                    </td>
                    <td><?= button("remove", $u["connection_id"], "Remove", "btn-red btn-small", "Remove this connection?") ?></td>
                </tr>
                <?php endforeach; ?>
            </table>

            </div>

            <div class="right">

            <h2>Requests (<?= count($requests) ?>)</h2>

            <table class="data-table">
                <?php foreach ($requests as $u): ?>
                <tr>
                    <td>
                        <a href="student_UserProfile.php?id=<?= $u["id"] ?>"><?= e($u["name"]) ?></a>
                        <br>
                        <span class="gray small"><?= e($u["skills"]) ?></span>
                    </td>
                    <td>
                        <?= button("accept", $u["connection_id"], "Accept") ?>
                        <?= button("remove", $u["connection_id"], "Decline", "btn-red btn-small") ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally 
    </div>

</body>

</html>
