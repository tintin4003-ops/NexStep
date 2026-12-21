<?php
require_once __DIR__ . "/../db.php";
require_once __DIR__ . "/../functions.php";
require_once __DIR__ . "/../models/User.php";

class UserController
{
    private $users;

    // No $role = public page (login, register)
    public function __construct($pdo, $role = "")
    {
        $this->users = new User($pdo);
        if ($role) {
            requireRole($pdo, $role);
        }
    }

    // ---------- Login and register ----------

    public function login()
    {
        if (!isset($_POST["email"])) {
            return isset($_GET["expired"]) ? "Please log in first. Your session may have expired." : "";
        }

        $user = $this->users->findByEmail(input("email"));
        if (!$user || !password_verify($_POST["password"] ?? "", $user["password"])) {
            return "Wrong email or password.";
        }
        if ($user["status"] == "Suspended") {
            return "Your account is suspended. Please contact the admin.";
        }

        // Session: who is logged in
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["last_active"] = time();

        // Cookie: remember only the email, for 30 days
        if (isset($_POST["remember"])) {
            setcookie("email", $user["email"], time() + 86400 * 30, "/");
        } else {
            setcookie("email", "", time() - 3600, "/");
        }
        redirect(dashboard());
    }

    public function register()
    {
        if (!isset($_POST["email"])) {
            return "";
        }
        $name = input("name");
        $email = input("email");
        $role = input("usertype");
        $password = $_POST["password"] ?? "";

        if (!in_array($role, ["student", "org", "mentor"], true)) {
            return "Please select what you are (Student, NGO or Mentor).";
        }
        if (strlen($name) < 2 || strlen($name) > 100) {
            return "Name must be 2 to 100 characters.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            return "Email is not valid.";
        }
        if ($this->users->findByEmail($email)) {
            return "This email is already registered.";
        }
        if (checkPassword($password)) {
            return checkPassword($password);
        }
        if ($password !== ($_POST["password2"] ?? "")) {
            return "Password and Confirm Password do not match.";
        }

        $this->users->create($name, $email, $password, $role);
        redirect("login.php");
    }

    // AJAX: {"taken": true} or {"taken": false}
    public function emailTaken($email)
    {
        return ["taken" => $this->users->findByEmail(trim($email)) !== false];
    }

    // ---------- Own profile ----------

    public function me()
    {
        return $this->users->find($_SESSION["user_id"]);
    }

    public function saveProfile()
    {
        if (isset($_POST["delete_account"])) {
            $this->users->delete($_SESSION["user_id"]);
            redirect("../controllers/logout.php");
        }
        if (!isset($_POST["name"])) {
            return "";
        }

        $other = $this->users->findByEmail(input("email"));

        if (strlen(input("name")) < 2 || strlen(input("name")) > 100) {
            return "Name must be 2 to 100 characters.";
        }
        if (!filter_var(input("email"), FILTER_VALIDATE_EMAIL) || strlen(input("email")) > 100) {
            return "Email is not valid.";
        }
        if ($other && $other["id"] != $_SESSION["user_id"]) {
            return "This email is already used by another account.";
        }
        if (input("web") !== "" && !preg_match("/^https?:\/\//", input("web"))) {
            return "The website must start with http:// or https://";
        }
        if (strlen(input("univ")) > 100 || strlen(input("loc")) > 100 || strlen(input("skills")) > 200 || strlen(input("web")) > 200 || strlen(input("bio")) > 1000) {
            return "One of the fields is too long.";
        }

        $this->users->update($_SESSION["user_id"], input("name"), input("email"), input("univ"), input("loc"), input("skills"), input("web"), input("bio"));
        $_SESSION["name"] = input("name");
        redirect(dashboard());
    }

    public function changePassword()
    {
        if (!isset($_POST["new"])) {
            return "";
        }
        if (!password_verify($_POST["old"] ?? "", $this->me()["password"])) {
            return "The current password is wrong.";
        }
        if (checkPassword($_POST["new"])) {
            return checkPassword($_POST["new"]);
        }
        if ($_POST["new"] !== ($_POST["new2"] ?? "")) {
            return "New Password and Confirm Password do not match.";
        }
        $this->users->setPassword($_SESSION["user_id"], $_POST["new"]);
        redirect(dashboard());
    }

    // ---------- Other people ----------

    // Search with a normal GET form (?q=...&role=...)
    public function people($role = null)
    {
        return $this->users->search(trim($_GET["q"] ?? ""), $role ?? $_GET["role"] ?? "");
    }

    public function show()
    {
        $user = $this->users->find($_GET["id"] ?? 0);
        if (!$user) {
            redirect(dashboard());
        }
        return $user;
    }

    // ---------- Connections ----------

    public function connections()
    {
        return $this->users->connections($_SESSION["user_id"]);
    }

    public function requests()
    {
        return $this->users->requests($_SESSION["user_id"]);
    }

    public function isConnected($userId)
    {
        return $this->users->findConnection($_SESSION["user_id"], $userId);
    }

    // Handles the buttons Connect, Accept, Decline and Remove
    public function connectionButtons()
    {
        $me = $_SESSION["user_id"];

        if (isset($_POST["connect"])) {
            $other = $this->users->find($_POST["connect"]);
            if ($other && $other["id"] != $me && in_array($other["role"], ["student", "mentor"]) && !$this->isConnected($other["id"])) {
                $this->users->connect($me, $other["id"]);
            }
        }
        if (isset($_POST["accept"])) {
            $this->users->acceptConnection($_POST["accept"], $me);
        }
        if (isset($_POST["remove"])) {
            $this->users->removeConnection($_POST["remove"], $me);
        }
    }

    // ---------- Admin ----------

    // Handles the buttons Suspend, Activate and Delete
    public function adminButtons()
    {
        if (isset($_POST["suspend"])) {
            $this->users->setStatus($_POST["suspend"], "Suspended");
        }
        if (isset($_POST["activate"])) {
            $this->users->setStatus($_POST["activate"], "Active");
        }
        if (isset($_POST["delete_user"])) {
            $this->users->delete($_POST["delete_user"]);
            redirect("admin_Users.php");
        }
    }

    public function sendWarning()
    {
        if (isset($_POST["delete_warning"])) {
            $this->users->deleteWarning($_POST["delete_warning"]);
            return "";
        }
        if (!isset($_POST["message"])) {
            return "";
        }
        if (!$this->users->find(input("user"))) {
            return "Please select a user.";
        }
        if (strlen(input("message")) < 5 || strlen(input("message")) > 255) {
            return "The message must be 5 to 255 characters.";
        }
        $this->users->addWarning(input("user"), input("message"));
        redirect("admin_Warnings.php");
    }

    public function allWarnings()
    {
        return $this->users->allWarnings();
    }

    public function myWarnings($userId = null)
    {
        return $this->users->warnings($userId ?? $_SESSION["user_id"]);
    }
}
