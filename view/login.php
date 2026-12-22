<?php
require "../controllers/UserController.php";
$controller = new UserController($pdo);
$error = $controller->login();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
       <script src="../controllers/js/login.js" defer></script>

</head>

<body>

   
    <div class="navbar">
        <div class="container">
            <a class="logo" href="index.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="index.php">Home</a>
            <a class="link current" href="login.php">Login</a>
            <a class="link" href="register.php">Register</a>
        </div>
    </div>

   
    <div class="main">
        <div class="container">

            <div class="card form-box">
                <h1>Login</h1>
                <form action="" method="post" novalidate onsubmit="return validateLogin()">

                    <label for="email">Email:</label>
                    <br>
                    <input type="email" id="email" name="email" value="<?= old("email", $_COOKIE["email"] ?? "") ?>" required>
                    <br><br>

                    <label for="password">Password:</label>
                    <br>
                    <input type="password" id="password" name="password" required>
                    <br><br>
                     <input type="checkbox" id="remember" name="remember"> <label for="remember">Remember my email</label>
                    <br><br>
                     <p id="error" class="red"><?= e($error) ?></p>
                    <input class="btn btn-full" type="submit" value="Login">
                       
                </form>
                <p class="small"><br><a href="register.php">Create an account</a></p>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally 
    </div>

</body>

</html>