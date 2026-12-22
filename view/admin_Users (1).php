<?php
require "../controllers/UserController.php";
$controller = new UserController($pdo, "admin");
$controller->adminButtons();
$people = $controller->people();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Manage Users - NexStep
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
            <a class="link current" href="admin_Users.php">Manage Users</a>
            <a class="link" href="admin_Posts.php">Manage Posts</a>
            <a class="link" href="admin_Warnings.php">Issue Warnings</a>
            <a class="link" href="admin_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    
    <div class="main">
        <div class="container">

            <div class="page-title">
                <h1>
                    Manage Users
                </h1>
                
            </div>

            <form class="search-box" action="#" method="get">
                <input type="search" name="q" value="<?= e($_GET["q"] ?? "") ?>" placeholder="Search by name or email...">
                <select name="role">
                    <option value="">All roles</option>
                    <option value="student">Student</option>
                    <option value="org">NGO / Organization</option>
                    <option value="mentor">Alumni & Mentor</option>
                </select>
                <button class="btn" type="submit">Search</button>
            </form>

            <table class="data-table">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th></th>
                </tr>
                <?php foreach ($people as $u): ?>
                <tr>
                    <td><a href="admin_UserProfile.php?id=<?= $u["id"] ?>"><?= e($u["name"]) ?></a></td>
                    <td><?= e($u["email"]) ?></td>
                    <td><?= ucfirst($u["role"]) ?></td>
                    <td><?= tag($u["status"]) ?></td>
                    <td>
                        <a class="btn btn-outline btn-small" href="admin_Warnings.php?user=<?= $u["id"] ?>">Warn</a>
                        <?php if ($u["status"] == "Active"): ?>
                        <?= button("suspend", $u["id"], "Suspend", "btn-outline btn-small", "Suspend this user?") ?>
                        <?php else: ?>
                        <?= button("activate", $u["id"], "Activate", "btn-outline btn-small") ?>
                        <?php endif; ?>
                        <?= button("delete_user", $u["id"], "Delete", "btn-red btn-small", "Delete this user and all their data?") ?>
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
