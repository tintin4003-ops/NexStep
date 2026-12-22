<?php
require "../controllers/UserController.php";
$controller = new UserController($pdo, "org");
$people = $controller->people("student");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profiles - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/org.css">

</head>

<body>

   <div class="navbar">
        <div class="container">
            <a class="logo" href="org_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="org_Dashboard.php">Dashboard</a>
            <a class="link " href="org_VolunteerForm.php">Post Volunteer</a>
            <a class="link" href="org_ManageEvents.php">Manage Events</a>
            <a class="link current" href="org_StudentList.php">Student Profiles</a>
            <a class="link" href="org_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>


    <div class="main">
        <div class="container">

            <div class="page-title">
                <h1>Student Profiles</h1>
                
            </div>

            <form class="search-box" action="#" method="get">
                <input type="search" name="q" value="<?= e($_GET["q"] ?? "") ?>" placeholder="Search by name, skill or university...">
                <select><option>All students</option></select>
                <button class="btn" type="submit">Search</button>
            </form>

            <table class="data-table">
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>About</th>
                    <th></th>
                </tr>
                <?php foreach ($people as $u): if ($u["status"] == "Suspended") continue; ?>
                <tr>
                    <td><a href="org_UserProfile.php?id=<?= $u["id"] ?>"><?= e($u["name"]) ?></a></td>
                    <td>Student</td>
                    <td class="gray small"><?= e($u["univ"]) ?> - <?= e($u["skills"]) ?></td>
                    <td><a class="btn btn-outline btn-small" href="org_UserProfile.php?id=<?= $u["id"] ?>">View profile</a></td>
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
