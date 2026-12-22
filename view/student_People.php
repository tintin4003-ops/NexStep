<?php
require "../controllers/UserController.php";
$controller = new UserController($pdo, "student");
$controller->connectionButtons();
$people = $controller->people();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>People - NexStep</title>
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

            <div class="page-title">
                <h1>People - Students and Mentors</h1>
                
            </div>

            <form class="search-box" action="#" method="get">
                <input type="search" name="q" value="<?= e($_GET["q"] ?? "") ?>" placeholder="Search by name or skill...">

                <select name="role">
                    <option value="">All</option>
                    <option value="student">Students</option>
                    <option value="mentor">Alumni & Mentors</option>
                </select>

                <button class="btn" type="submit">Search</button>

            </form>

            <table class="data-table">
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>About</th>
                    <th></th>
                </tr>
                <?php foreach ($people as $u): if ($u["status"] == "Suspended" || $u["id"] == $_SESSION["user_id"]) continue; ?>
                <tr>
                    <td><a href="student_UserProfile.php?id=<?= $u["id"] ?>"><?= e($u["name"]) ?></a></td>
                    <td><?= ucfirst($u["role"]) ?></td>
                    <td class="gray small"><?= e($u["skills"]) ?></td>
                    <td>
                        <a class="btn btn-outline btn-small" href="student_UserProfile.php?id=<?= $u["id"] ?>">View profile</a>
                        <?php if ($u["role"] != "org" && !$controller->isConnected($u["id"])) echo button("connect", $u["id"], "Connect"); ?>
                    </td>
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
