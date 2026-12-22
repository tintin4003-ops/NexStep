<?php
session_start();
date_default_timezone_set("Asia/Dhaka");

$error = "";        

function isLoggedIn($pdo)
{
    $timeout = 1800;    
    if (!isset($_SESSION["user_id"])) {
        return false;
    }
    $user = (new User($pdo))->find($_SESSION["user_id"]);
    $age  = time() - $_SESSION["last_active"];

    if (!$user || $user["status"] == "Suspended" || $age > $timeout) {
        session_unset();
        session_destroy();
        return false;
    }
    $_SESSION["last_active"] = time();
    return true;
}

// Only this role may open the page

function requireRole($pdo, $role)
{
    if (!isLoggedIn($pdo)) {
        redirect("login.php?expired=1");
    }
    if ($_SESSION["role"] != $role) {
        redirect(dashboard());
    }
}

function dashboard()
{
    $pages = ["student" => "student_Dashboard.php", "org" => "org_Dashboard.php", "mentor" => "mntr_dashboard.php", "admin" => "admin_Dashboard.php"];
    return $pages[$_SESSION["role"]];
}

function redirect($page)
{
    header("Location: " . $page);
    exit;
}


function input($name)
{
    return trim($_POST[$name] ?? "");}

    // Keep what the user typed after an error

function old($name, $saved = "")
{
    return e($_POST[$name] ?? $saved);
}


function checkPassword($password)
{
    if (strlen($password) < 8)                    return "Password must be at least 8 characters.";
    if (!preg_match("/[A-Z]/", $password))        return "Password must have at least one capital letter.";
    if (!preg_match("/[a-z]/", $password))        return "Password must have at least one small letter.";
    if (!preg_match("/[0-9]/", $password))        return "Password must have at least one number.";
    if (!preg_match("/[^A-Za-z0-9]/", $password)) return "Password must have at least one special character.";
    return "";
}


// Make text safe before printing it

function e($text)
{
    return htmlspecialchars($text ?? "", ENT_QUOTES, "UTF-8");
}


function button($name, $value, $text, $class = "btn-small", $question = "")
{
    $confirm = $question ? "onsubmit=\"return confirm('$question')\"" : "";
    return "<form action='' method='post' style='display:inline' $confirm>
            <button class='btn $class' name='$name' value='$value'>$text</button></form>";
}


function tag($text)
{
    $colors = [
        "Volunteer" => "tag-orange", "Event" => "tag-orange", "Seminar" => "tag-orange", "Workshop" => "tag-orange",
        "Internship / Job" => "tag-blue", "Study Material" => "tag-purple", "Career Tip" => "tag-purple", "Learning Path" => "tag-purple",
        "Pending" => "tag-yellow", "Approved" => "tag-green", "Active" => "tag-green", "Visible" => "tag-green",
        "Rejected" => "tag-red", "Suspended" => "tag-red", "Hidden" => "tag-red"
    ];
    return "<span class='tag " . ($colors[$text] ?? "") . "'>" . e($text) . "</span>";
}

function showDate($date, $format = "j M Y")
{
    return $date ? date($format, strtotime($date)) : "-";
}


function isEvent($type)
{
    return in_array($type, ["Volunteer", "Event", "Seminar", "Workshop"]);
}


function detailPage($post)
{
    $page = isEvent($post["type"]) ? "student_EventDetail.php" : "student_PostDetail.php";
    return $page . "?id=" . $post["id"];
}


function editPage($post)
{
    $pages = ["Workshop" => "mntr_workshop.php", "Study Material" => "mntr_material.php", "Internship / Job" => "mntr_job.php", "Career Tip" => "mntr_tip.php", "Learning Path" => "mntr_tip.php"];
    return ($pages[$post["type"]] ?? "org_VolunteerForm.php") . "?id=" . $post["id"];
}
