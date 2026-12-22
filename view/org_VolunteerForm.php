<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "org");
$post = $controller->formPost();
$error = $controller->save($post, ["Volunteer", "Event", "Seminar"], "org_ManageEvents.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Volunteer Opportunity - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/org.css">
   <script src="../controllers/js/org.js" defer></script>

</head>

<body>

 

    <div class="navbar">
        <div class="container">
            <a class="logo" href="org_Dashboard.php"><span class="logo-box">N</span>NexStep</a>
            <a class="link" href="org_Dashboard.php">Dashboard</a>
            <a class="link current" href="org_VolunteerForm.php">Post Volunteer</a>
            <a class="link" href="org_ManageEvents.php">Manage Events</a>
            <a class="link" href="org_StudentList.php">Student Profiles</a>
            <a class="link" href="org_Profile.php">Profile</a>
            <a class="link" href="../controllers/logout.php">Logout</a>
        </div>
    </div>

    
    <div class="main">
        <div class="container">

            <div class="card form-box">
                <h1>Post a Volunteer Opportunity / Event</h1>
                <form action="" method="post" novalidate onsubmit="return validateEvent()">
                    <table class="table">
                <tr>
                    <td class="labelC"><label for="type">Type</label></td>
                    <td>
                        <select id="type" name="type">
                            <?php foreach (["Volunteer", "Event", "Seminar"] as $t): ?>
                            <option <?php if (old("type", $post["type"]) == $t) echo "selected"; ?>><?= $t ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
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
                        <label for="body">Description<span class="red">*</span></label>
                    </td>
                    <td>
                        <textarea id="body" name="body"><?= old("body", $post["body"]) ?></textarea>
                    </td>
                </tr>
                <tr>
                    <td class="labelC">
                        <label for="date">Date and time<span class="red">*</span></label>
                    </td>
                    <td>
                        <input type="datetime-local" id="date" name="date" value="<?= old("date", $post["date"]) ?>" required>
                    </td>
                </tr>
                <tr>
                    <td class="labelC">
                        <label for="seats">Number of seats</label>
                        <br>
                        <span class="subtext">(leave empty for no limit)</span>
                    </td>
                    <td>
                        <input type="number" id="seats" name="seats" min="1" value="<?= old("seats", $post["seats"]) ?>">
                    </td>
                </tr>
                <tr>
                    <td class="labelC">
                        <label for="location">Location</label>
                    </td>
                    <td>
                        <input type="text" id="location" name="place" value="<?= old("place", $post["place"]) ?>">
                    </td>
                </tr>
                    </table>
                    <br>
                       <p id="error" class="red"><?= e($error) ?></p>
                    <input class="btn" type="submit" value="Publish">
                    <a class="btn btn-outline" href="org_ManageEvents.php">Cancel</a>
                </form>
            </div>

        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally 
    </div>

</body>

</html>
