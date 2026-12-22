<?php
require_once __DIR__ . "/../db.php";
require_once __DIR__ . "/../functions.php";
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/Post.php";

class PostController
{
    private $posts;

    public function __construct($pdo, $role = "")
    {
        $this->posts = new Post($pdo);
        if ($role) {
            requireRole($pdo, $role);
        }
    }

    

    public function latest()
    {
        return array_slice($this->posts->search("", ""), 0, 3);
    }

    public function myPosts()
    {
        return $this->posts->byUser($_SESSION["user_id"]);
    }

    public function postsOf($userId)
    {
        return $this->posts->byUser($userId);
    }

    public function allPosts()
    {
        return $this->posts->all();
    }

    // The post from ?id=...
    public function show()
    {
        $post = $this->posts->find($_GET["id"] ?? 0);
        $role = $_SESSION["role"];

        if (!$post) {
            redirect(dashboard());                              // there is no such post
        }
        if ($role == "admin") {
            return $post;                                       // the admin sees every post
        }
        if ($post["user_id"] == $_SESSION["user_id"]) {
            return $post;                                       // everyone sees their own posts
        }
        if ($role == "student" && $post["status"] == "Visible") {
            return $post;                                       // students see visible posts
        }
        redirect(dashboard());                                  // not allowed
    }

    // ajax: the posts for the browse page
    public function searchPosts($text, $type)
    {
        $list = $this->posts->search(trim($text), $type);
        foreach ($list as $i => $post) {
            $list[$i]["tag"]  = tag($post["type"]);
            $list[$i]["page"] = detailPage($post);
            $list[$i]["day"]  = $post["date"] ? showDate($post["date"]) : "";
        }
        return $list;
    }

    
    public function formPost()
    {
        if (isset($_GET["id"])) {
            $post = $this->show();
            if ($post["user_id"] != $_SESSION["user_id"]) {
                redirect(dashboard());
            }
            $post["date"] = $post["date"] ? date("Y-m-d\TH:i", strtotime($post["date"])) : "";
            return $post;
        }
        return ["id" => 0, "type" => "", "title" => "", "body" => "", "date" => "", "seats" => "", "place" => "", "category" => "", "company" => "", "link" => "", "file" => ""];
    }

   
    public function save($post, $types, $next)
    {
        if (!isset($_POST["title"])) {
            return "";
        }

        $post["type"] = count($types) == 1 ? $types[0] : input("type");
        foreach (["title", "body", "date", "seats", "place", "category", "company", "link"] as $field) {
            $post[$field] = input($field);
        }

        if (!in_array($post["type"], $types, true)) {
            return "Please select a valid type.";
        }
        if (strlen($post["title"]) < 3 || strlen($post["title"]) > 100) {
            return "Title must be 3 to 100 characters.";
        }
        if (strlen($post["body"]) < 10 || strlen($post["body"]) > 2000) {
            return "Description must be 10 to 2000 characters.";
        }
        if (strlen($post["place"]) > 200 || strlen($post["category"]) > 100 || strlen($post["company"]) > 100 || strlen($post["link"]) > 200) {
            return "One of the fields is too long.";
        }

        if (isEvent($post["type"])) {
            $date = DateTime::createFromFormat("Y-m-d\TH:i", $post["date"]);
            if (!$date) {
                return "Please choose the date and time.";
            }
            if ($date < new DateTime()) {
                return "The date must be in the future.";
            }
            if ($post["seats"] !== "" && (!ctype_digit($post["seats"]) || $post["seats"] < 1 || $post["seats"] > 10000)) {
                return "Number of seats must be 1 to 10000.";
            }
        }
        if ($post["type"] == "Internship / Job" && $post["company"] === "") {
            return "Please enter the company name.";
        }
        if ($post["link"] !== "" && !preg_match("/^https?:\/\//", $post["link"])) {
            return "The link must start with http:// or https://";
        }
        if ($post["type"] == "Study Material") {
            $isNewFile = isset($_FILES["file"]) && $_FILES["file"]["name"] != "";

            if (!$isNewFile && $post["file"] == "") {
                return "Please choose a file to upload.";
            }
            if ($isNewFile) {
                $message = $this->checkFile($_FILES["file"]);
                if ($message != "") {
                    return $message;
                }
                $post["file"] = $this->saveFile($_FILES["file"]);
            }
        }

        
        $post["date"]  = $post["date"] ?: null;
        $post["seats"] = $post["seats"] ?: null;

        if ($post["id"]) {
            $this->posts->update($post["id"], $post);
        } else {
            $this->posts->create($_SESSION["user_id"], $post);
        }
        redirect($next);
    }

    
    private function checkFile($file)
    {
        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

        if (!in_array($ext, ["pdf", "doc", "docx", "ppt", "pptx", "zip"])) {
            return "Only PDF, Word, PowerPoint or ZIP files are allowed.";
        }
        if ($file["error"] != 0 || $file["size"] > 5 * 1024 * 1024) {
            return "Upload failed. The file must be 5 MB or smaller.";
        }
        return "";
    }

    
    private function saveFile($file)
    {
        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $newName = uniqid("file_") . "." . $ext;
        move_uploaded_file($file["tmp_name"], "../uploads/" . $newName);
        return $newName;
    }

    
    public function postButtons($next)
    {
        $isAdmin = $_SESSION["role"] == "admin";

        if (isset($_POST["delete_post"])) {
            $post = $this->posts->find($_POST["delete_post"]);
            $isMine = $post && $post["user_id"] == $_SESSION["user_id"];

            if ($isMine || $isAdmin) {
                $this->posts->delete($_POST["delete_post"]);
                redirect($next);
            }
        }
        if (isset($_POST["hide"]) && $isAdmin) {
            $this->posts->setStatus($_POST["hide"], "Hidden");
        }
        if (isset($_POST["unhide"]) && $isAdmin) {
            $this->posts->setStatus($_POST["unhide"], "Visible");
        }
    }

    
    public function register($post)
    {
        if (!isset($_POST["note"])) {
            return "";
        }
        if (!isEvent($post["type"]) || $this->myRegistration($post["id"])) {
            return "You cannot register for this.";
        }
        if (strtotime($post["date"]) < time()) {
            return "This event is over.";
        }
        if ($post["seats"] && $post["taken"] >= $post["seats"]) {
            return "Sorry, all seats are taken.";
        }
        if (strlen(input("note")) > 200) {
            return "The message must not exceed 200 characters.";
        }
        $this->posts->register($post["id"], $_SESSION["user_id"], input("note"));
        redirect("student_Registrations.php");
    }

    public function myRegistration($postId)
    {
        return $this->posts->myRegistration($postId, $_SESSION["user_id"]);
    }

    public function myRegistrations()
    {
        if (isset($_POST["cancel"])) {
            $this->posts->cancelRegistration($_POST["cancel"], $_SESSION["user_id"]);
        }
        return $this->posts->registrationsOfStudent($_SESSION["user_id"]);
    }

    public function registrationsOf($postId)
    {
        return $this->posts->registrationsOfPost($postId);
    }

    
    public function countStatus($list, $status)
    {
        $count = 0;
        foreach ($list as $row) {
            if ($row["status"] == $status) {
                $count++;
            }
        }
        return $count;
    }

    public function total($list, $column)
    {
        $sum = 0;
        foreach ($list as $row) {
            $sum = $sum + $row[$column];
        }
        return $sum;
    }

    // ajax approve or reject a student
    public function changeStatus($id, $status)
    {
        if ($status != "Approved" && $status != "Rejected") {
            return ["error" => "Wrong status."];
        }

        $registration = $this->posts->findRegistration($id);
        if (!$registration) {
            return ["error" => "Registration not found."];
        }

        // Only the owner of the post may approve or reject
        $post = $this->posts->find($registration["post_id"]);
        if ($post["user_id"] != $_SESSION["user_id"]) {
            return ["error" => "This is not your post."];
        }

        $this->posts->setRegistrationStatus($id, $status);
        return ["status" => $status];
    }
}
