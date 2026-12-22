<?php
require "../controllers/UserController.php";
$controller = new UserController($pdo);
if (!isLoggedIn($pdo)) {
    redirect("login.php?expired=1");
}
$error = $controller->changePassword();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Password - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="../controllers/js/password.js" defer></script>
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="index.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="<?= dashboard() ?>">Dashboard</a>
        </div>
    </div>

    <div class="main">
        <div class="container">

            
            <div class="card form-box">
                <h1>Set a New Password</h1>
                <p class="gray">Write your new password two times.</p>
                <form action="" method="post" novalidate onsubmit="return validateResetPassword()">

                    <label for="old">Current password:</label>
                    <br>
                    <input type="password" id="old" name="old" required>
                    <br><br>

                    <label for="new">New password:</label>
                    <br>
                    <input type="password" id="new" name="new" required>
                    <br>
                    <span class="subtext">At least 8 characters with a capital letter, a small letter, a number and a special character.</span>
                    <br><br>

                    <label for="new2">Confirm new password:</label>
                    <br>
                    <input type="password" id="new2" name="new2" required>
                    <br><br>

                    <p id="error" class="red"><?= e($error) ?></p>
                    <input class="btn btn-full" type="submit" value="Save new password">
                </form>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally
    </div>

</body>

</html>
