<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "student");
$registrations = $controller->myRegistrations();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Registrations - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/student.css">
       <script src="../controllers/js/student.js" defer></script>
  
</head>

<body>

   
    <div class="navbar">
        <div class="container">
             <a class="logo" href="student_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
             <a class="link" href="student_Dashboard.php">Dashboard</a>
            <a class="link" href="student_Browse.php">Browse</a>
             <a class="link" href="student_People.php">People</a>
             <a class="link current" href="student_Registrations.php">My Registrations</a>
            <a class="link" href="student_Connections.php">Connections</a>
            <a class="link" href="student_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

 
    <div class="main">
        <div class="container">

            <div class="page-title">
                <h1>My Registrations</h1>
                
            </div>

            <table class="data-table">
                <tr>
                    <th>Activity</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
                <?php foreach ($registrations as $r): ?>
                <tr>
                    <td><a href="student_EventDetail.php?id=<?= $r["post_id"] ?>"><?= e($r["title"]) ?></a></td>
                    <td><?= e($r["type"]) ?></td>
                    <td><?= showDate($r["date"]) ?></td>
                    <td><?= tag($r["status"]) ?></td>
                    <td><?php if ($r["status"] != "Rejected") echo button("cancel", $r["id"], "Cancel", "btn-red btn-small", "Cancel this registration?"); ?></td>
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
