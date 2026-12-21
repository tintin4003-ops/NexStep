<?php
require "../controllers/UserController.php";
$controller = new UserController($pdo, "student");
$error = $controller->saveProfile();
$me = $controller->me();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/student.css">
       <script src="../controllers/js/password.js" defer></script>
  
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="student_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="student_Dashboard.php">Dashboard</a>
            <a class="link" href="student_Browse.php">Browse</a>
            <a class="link" href="student_People.php">People</a>
            <a class="link" href="student_Registrations.php">My Registrations</a>
            <a class="link" href="student_Connections.php">Connections</a>
            <a class="link current" href="student_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    
    <div class="main">
        <div class="container">

            <div class="page-title">
                <h1>My Profile</h1>
                <a class="btn btn-outline" href="reset_Pass.php">Change Password</a>
            </div>

            <div class="card form-box">
                <h2>View / Edit Profile</h2>
                <form action="" method="post">
                    <table class="table">
                <tr>
                    <td class="labelC"><label for="name">Full name</label></td>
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
                        <label for="univ">University / Organization</label>
                    </td>
                    <td>
                        <input type="text" id="univ" name="univ" value="<?= old("univ", $me["univ"]) ?>">
                    </td>
                </tr>
                <tr>
                    <td class="labelC"><label for="loc">Location</label></td>
                    <td>
                        <input type="text" id="loc" name="loc" value="<?= old("loc", $me["loc"]) ?>">
                    </td>
                </tr>
                <tr>
                    <td class="labelC">
                        <label for="skills">Skills</label>
                    </td>
                    <td>
                        <input type="text" id="skills" name="skills" value="<?= old("skills", $me["skills"]) ?>">
                    </td>
                </tr>
                <tr>
                    <td class="labelC">
                        <label for="web">Website / LinkedIn</label>
                    </td>
                    <td>
                        <input type="url" id="web" name="web" value="<?= old("web", $me["web"]) ?>">
                    </td>
                </tr>
                <tr>
                    <td class="labelC">
                        <label for="bio">About me</label>
                    </td>
                    <td>
                        <textarea id="bio" name="bio"><?= old("bio", $me["bio"]) ?></textarea>
                    </td>
                </tr>
                    </table>
                    <br>
                    <p class="red"><?= e($error) ?></p> <input class="btn" type="submit" value="Save changes">
                </form>
            </div>

            <div class="card form-box">
                <h2>Delete Account</h2>
                <p class="gray">This will permanently remove your account and data.</p>
                <?= button("delete_account", 1, "Delete my account", "btn-red", "Delete your account and all your data?") ?>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally 
    </div>

</body>

</html>
