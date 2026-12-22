<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "mentor");
$post = $controller->formPost();
$error = $controller->save($post, ["Internship / Job"], "mntr_MyPosts.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommend / Announce Internship or Job - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mentor.css">
     

</head>

<body>

    <div class="navbar">
        <div class="container">
            <a class="logo" href="mntr_dashboard.php"><span class="logo-box">N</span>NexStep</a>
           <a class="link" href="mntr_dashboard.php">Dashboard</a>
             <a class="link" href="mntr_workshop.php">Host Workshop</a>
             <a class="link" href="mntr_material.php">Upload Material</a>
             <a class="link current" href="mntr_job.php">Internship/Job</a>
            <a class="link" href="mntr_tip.php">Career Tips</a>
           <a class="link" href="mntr_MyPosts.php">My Posts</a>
            <a class="link" href="mntr_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="container">

            <div class="card form-box">
                <h1>Recommend / Announce Internship or Job</h1>
                <form action="" method="post" novalidate onsubmit="return validateJob()">
                    <table class="table">
                <tr>
                    <td class="labelC"><label for="title">Title<span class="red">*</span></label></td>
                    <td><input type="text" id="title" name="title" value="<?= old("title", $post["title"]) ?>" required></td></tr>
                
                <tr>
                    <td class="labelC"><label for="body">Description<span class="red">*</span></label></td>
                    <td><textarea id="body" name="body"><?= old("body", $post["body"]) ?></textarea></td></tr>
                
                <tr>
                    <td class="labelC"><label for="company">Company</label></td>
                    <td><input type="text" id="company" name="company" value="<?= old("company", $post["company"]) ?>"></td></tr>
                
                <tr>
                    <td class="labelC"><label for="link">Application link</label></td>
                    <td><input type="url" id="link" name="link" placeholder="https://" value="<?= old("link", $post["link"]) ?>"></td> </tr>
               
                    </table>
                    <br>
                       <p id="error" class="red"><?= e($error) ?></p>
                    <input class="btn" type="submit" value="Publish">
                    <a class="btn btn-outline" href="mntr_dashboard.php">Cancel</a>
                </form>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally 
    </div>
<script src="../controllers/js/mntr.js"></script>
</body>

</html>
