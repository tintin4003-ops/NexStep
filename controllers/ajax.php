<?php
// Every AJAX request comes here. The answer is always JSON.
require "../controllers/UserController.php";
require "../controllers/PostController.php";
header("Content-Type: application/json");

$action = $_GET["action"] ?? "";

if ($action == "email") {
    $controller = new UserController($pdo);
    $data = $controller->emailTaken($_GET["email"] ?? "");
} elseif (!isLoggedIn($pdo)) {
    $data = ["error" => "Please log in again."];
} elseif ($action == "posts") {
    $controller = new PostController($pdo);
    $data = $controller->searchPosts($_GET["q"] ?? "", $_GET["type"] ?? "");
} elseif ($action == "status") {
    $controller = new PostController($pdo);
    $data = $controller->changeStatus(input("id"), input("status"));
} else {
    $data = ["error" => "Unknown action."];
}

echo json_encode($data);
