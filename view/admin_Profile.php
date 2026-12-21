<?php
require "../controllers/UserController.php";
$controller = new UserController($pdo, "admin");
$error = $controller->saveProfile();
$me = $controller->me();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        My Profile - NexStep
    </title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/admin.css">
       <script src="../controllers/js/password.js" defer></script>
  
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="admin_Dashboard.php">
                <span class="logo-box">N</span>NexStep
            </a>
            <a class="link" href="admin_Dashboard.php">Dashboard</a>
            <a class="link" href="admin_Users.php">Manage Users</a>
            <a class="link " href="admin_Posts.php">Manage Posts</a>
            <a class="link" href="admin_Warnings.php">Issue Warnings</a>
            <a class="link current" href="admin_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>
    
    <div class="main">
        <div class="container">

            <div class="page-title">
                <h1>
                    My Profile
                </h1>
                   <a class="btn btn-outline" href="reset_Pass.php">Change Password</a>
            </div>

            <div class="card form-box">
                <h2>
                    View / Edit Profile
                </h2>
                <form action="" method="post">
                    <table class="table">
                <tr>
                    <td class="labelC">
                        <label for="name">Full name</label>
                    </td>
                    <td>
                        <input type="text" id="name" name="name" value="<?= old("name", $me["name"]) ?>">
                    </td>
                </tr>
                <tr>
                    <td class="labelC">
                        <label for="email">Email</label>
                    </td>
                    <td>
                        <input type="email" id="email" name="email" value="<?= old("email", $me["email"]) ?>">
                    </td>
                </tr>
               
                <tr>
                    <td class="labelC">
                        <label for="loc">Location</label>
                    </td>
                    <td>
                        <input type="text" id="loc" name="loc" value="<?= old("loc", $me["loc"]) ?>">
                    </td>
                </tr>
               
               
               
                    </table>
                    <br>
                    <p class="red"><?= e($error) ?></p> <input class="btn" type="submit" value="Save changes">
                </form>
            </div>

        

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally 
    </div>

</body>

</html>
