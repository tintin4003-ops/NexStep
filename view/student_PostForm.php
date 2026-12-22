<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "student");
$post = $controller->formPost();
$error = $controller->save($post, ["Skill Post"], "student_Browse.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Post - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/student.css">
        <script src="../controllers/js/student.js" defer></script>
</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="student_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="student_Dashboard.php">Dashboard</a>
            <a class="link current" href="student_Browse.php">Browse</a>
            <a class="link" href="student_People.php">People</a>
            <a class="link" href="student_Registrations.php">My Registrations</a>
            <a class="link" href="student_Connections.php">Connections</a>
            <a class="link" href="student_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">

            <div class="card form-box">
                <h1>Share a Skill or Study Post</h1>
                <form action="" method="post" novalidate onsubmit="return validatePost()">
                    <table class="table">
                        <tr>
                            <td class="labelC">
                                <label for="title">Title<span class="red">*</span></label>
                            </td>
                            <td>
                                <input type="text" id="title" name="title" value="<?= old("title", $post["title"]) ?>" required>
                            </td>
                        </tr>
                        <tr>
                            <td class="labelC">
                                <label for="category">Category</label>
                            </td>
                            <td><input type="text" id="category" name="category" placeholder="e.g. Web Development" value="<?= old("category", $post["category"]) ?>"></td>
                        </tr>
                        <tr>
                            <td class="labelC">
                                <label for="body">Description<span class="red">*</span></label>
                            </td>
                            <td>
                                <textarea id="body" name="body" required><?= old("body", $post["body"]) ?></textarea></td>
                        </tr>
                    </table>
                    <br>
                       <p id="error" class="red"><?= e($error) ?></p>
                       
                    <input class="btn" type="submit" value="Publish">
                    <a class="btn btn-outline" href="student_Browse.php">Cancel</a>
                </form>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally
    </div>

</body>

</html>
