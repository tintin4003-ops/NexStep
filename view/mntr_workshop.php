<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "mentor");
$post = $controller->formPost();
$error = $controller->save($post, ["Workshop"], "mntr_MyPosts.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Host a Workshop - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mentor.css">
      
    
</head>

<body>


    <div class="navbar">
        <div class="container">
            <a class="logo" href="mntr_dashboard.php"><span class="logo-box">N</span>NexStep</a>
             <a class="link" href="mntr_dashboard.php">Dashboard</a>
            <a class="link current" href="mntr_workshop.php">Host Workshop</a>
            <a class="link" href="mntr_material.php">Upload Material</a>
             <a class="link" href="mntr_job.php">Internship/Job</a>
             <a class="link" href="mntr_tip.php">Career Tips</a>
            <a class="link" href="mntr_MyPosts.php">My Posts</a>
            <a class="link" href="mntr_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>


     <div class="main">
         <div class="container">

            <div class="card form-box">
                   <form action="" method="post" novalidate onsubmit="return validateWorkshop()">
                     <table class="table">
                <tr>
                    <td class="labelC"><label for="title">Title<span class="red">*</span></label></td>
                      <td><input type="text" id="title" name="title" value="<?= old("title", $post["title"]) ?>" required></td>
                   </tr>
                   <tr>
                           <td class="labelC"><label for="body">Description<span class="red">*</span></label></td>
                    <td><textarea id="body" name="body"><?= old("body", $post["body"]) ?></textarea></td>
                   <tr>
                        <td class="labelC"><label for="date">Date and time<span class="red">*</span></label></td>
                    <td><input type="datetime-local" id="date" name="date" value="<?= old("date", $post["date"]) ?>" required></td>
                   <tr>
                      <td class="labelC"><label for="seats">Number of seats</label></td>
                    <td><input type="number" id="seats" name="seats" min="1" value="<?= old("seats", $post["seats"]) ?>"></td>
                  </tr>
                  <tr>
                     <td class="labelC"><label for="place">Place / meeting link</label></td>
                    <td><input type="text" id="place" name="place" value="<?= old("place", $post["place"]) ?>"></td>
                 </tr>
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
