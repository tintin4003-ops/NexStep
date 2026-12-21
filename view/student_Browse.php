<?php
require "../controllers/PostController.php";
$controller = new PostController($pdo, "student");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse - NexStep</title>
    <link rel="stylesheet" href="css/style.css">
       <link rel="stylesheet" href="css/student.css">
       <script src="../controllers/js/student.js" defer></script>
   
</head>

<body onload="searchPosts()">

    

  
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

            <div class="page-title">
                <h1>Browse Skills, Study Materials and Posts</h1>
                <a class="btn" href="student_PostForm.php">+ New Post</a>
            </div>

            <form class="search-box" onsubmit="searchPosts(); return false;">
                <input type="search" id="search" oninput="searchPosts()" placeholder="Search by title or topic...">
                <select id="type" onchange="searchPosts()">
                    <option value="">All types</option>
                     <option>Volunteer</option>
                    <option>Event</option>
                     <option>Seminar</option>
                     <option>Workshop</option>
                    <option>Study Material</option>
                     <option>Internship / Job</option>
                     <option>Career Tip</option>
                    <option>Learning Path</option>
                    <option>Skill Post</option>

                </select>
                <button class="btn" type="submit">Search</button>
            </form>

            <div id="posts"></div>


        </div>
    </div>

    <div class="footer">
        NexStep - Connecting Students with Skills, Mentors and Opportunities Globally 
    </div>

</body>

</html>
